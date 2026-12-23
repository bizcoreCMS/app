<?php

namespace Tests\Feature;

use App\Models\AdminAuditLog;
use App\Models\AdminPermission;
use App\Models\AdminRole;
use App\Models\User;
use App\Services\AdminAccessManager;
use Database\Seeders\AdminAccessSeeder;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Laravel\Fortify\Fortify;
use PragmaRX\Google2FA\Google2FA;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(AdminAccessSeeder::class);
    }

    public function test_admin_routes_require_an_admin_session(): void
    {
        $this->get('/admin')
            ->assertRedirect(route('login'));
    }

    public function test_admin_registration_is_disabled(): void
    {
        $this->get('/admin/register')->assertNotFound();
        $this->post('/admin/register')->assertNotFound();
    }

    public function test_member_account_cannot_sign_in_to_the_admin_guard(): void
    {
        $member = User::factory()->create();

        $this->post(route('login.store'), [
            'email' => $member->email,
            'password' => 'password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest('admin');
        $this->assertDatabaseHas('admin_audit_logs', [
            'event' => 'admin.auth.failed',
            'subject_id' => null,
        ]);
        $this->assertSame([], AdminAuditLog::query()->firstOrFail()->context);
    }

    public function test_admin_without_confirmed_two_factor_is_sent_to_setup(): void
    {
        $admin = $this->userWithRole('super_admin');

        $this->post(route('login.store'), [
            'email' => $admin->email,
            'password' => 'password',
            'remember' => '1',
        ])->assertRedirect('/admin');

        $this->assertAuthenticatedAs($admin, 'admin');
        $this->get('/admin')->assertRedirect(route('admin.two-factor.setup'));
        $this->get(route('admin.two-factor.setup'))
            ->assertRedirect(route('password.confirm'));
    }

    public function test_admin_two_factor_setup_requires_password_confirmation_and_enables_authentication(): void
    {
        $admin = $this->userWithRole('super_admin');

        $this->post(route('login.store'), [
            'email' => $admin->email,
            'password' => 'password',
        ])->assertRedirect('/admin');
        $this->get('/admin')->assertRedirect(route('admin.two-factor.setup'));
        $this->get(route('admin.two-factor.setup'))->assertRedirect(route('password.confirm'));

        $this->post(route('password.confirm.store'), ['password' => 'password'])
            ->assertRedirect(route('admin.two-factor.setup'));

        $this->get(route('admin.two-factor.setup'))
            ->assertOk()
            ->assertSee('Enable two-factor authentication');
        $this->post(route('two-factor.enable'))
            ->assertRedirect(route('admin.two-factor.setup'));

        $admin->refresh();
        $secret = Fortify::currentEncrypter()->decrypt($admin->two_factor_secret);
        $this->get(route('admin.two-factor.setup'))
            ->assertOk()
            ->assertSee('Scan and confirm');

        $code = app(Google2FA::class)->getCurrentOtp($secret);
        $this->post(route('two-factor.confirm'), ['code' => $code])
            ->assertRedirect(route('admin.two-factor.setup'));

        $this->get(route('admin.two-factor.setup'))
            ->assertOk()
            ->assertSeeInOrder(['Save these recovery', 'codes somewhere secure']);
        $this->assertTrue($admin->fresh()->hasEnabledTwoFactorAuthentication());

        $this->get(route('admin.two-factor.setup'))
            ->assertOk()
            ->assertDontSee('Save these recovery codes');
    }

    public function test_admin_login_requires_a_valid_two_factor_code(): void
    {
        [$admin, $secret] = $this->userWithTwoFactor('super_admin');

        $loginResponse = $this->post(route('login.store'), [
            'email' => $admin->email,
            'password' => 'password',
        ]);

        $loginResponse->assertRedirect(route('two-factor.login'))
            ->assertSessionHas('login.id', $admin->getKey());
        $this->assertGuest('admin');

        $code = app(Google2FA::class)->getCurrentOtp($secret);
        $this->post(route('two-factor.login.store'), ['code' => $code])
            ->assertRedirect('/admin');

        $this->assertAuthenticatedAs($admin, 'admin');
        $this->get('/admin')->assertOk()->assertSee('Admin portal');
    }

    public function test_two_factor_challenge_expires_after_five_minutes(): void
    {
        $admin = $this->userWithTwoFactor('super_admin')[0];

        $response = $this->withSession([
            'login.id' => $admin->getKey(),
            'admin.challenge_started_at' => now()->subMinutes(6)->timestamp,
        ])->get(route('two-factor.login'));

        $response->assertRedirect(route('login'))
            ->assertSessionMissing('login.id');
        $this->assertGuest('admin');
    }

    public function test_admin_session_expires_after_fifteen_minutes_of_inactivity(): void
    {
        $admin = $this->userWithTwoFactor('super_admin')[0];

        $this->actingAs($admin, 'admin')
            ->withSession(['admin.last_activity_at' => now()->subMinutes(16)->timestamp])
            ->get('/admin')
            ->assertRedirect(route('login'));

        $this->assertGuest('admin');
    }

    public function test_read_only_auditor_can_view_but_not_change_roles(): void
    {
        $auditor = $this->userWithTwoFactor('read_only_auditor')[0];
        $financeRole = AdminRole::query()->where('slug', 'finance_administrator')->firstOrFail();
        $contentPermission = AdminPermission::query()->where('slug', 'admin.content.manage')->firstOrFail();

        $this->actingAs($auditor, 'admin')
            ->get(route('admin.roles.index'))
            ->assertOk()
            ->assertSee('Roles and permissions');

        $this->actingAs($auditor, 'admin')
            ->put(route('admin.roles.update', $financeRole), [
                'permissions' => [$contentPermission->getKey()],
            ])
            ->assertForbidden();

        $this->assertFalse($financeRole->permissions()->whereKey($contentPermission->getKey())->exists());
    }

    public function test_admin_manager_can_assign_roles_to_an_existing_account(): void
    {
        $admin = $this->userWithTwoFactor('super_admin')[0];
        $member = User::factory()->create();
        $supportRole = AdminRole::query()->where('slug', 'support_administrator')->firstOrFail();

        $this->actingAs($admin, 'admin')
            ->post(route('admin.users.roles.sync'), [
                'email' => $member->email,
                'roles' => [$supportRole->getKey()],
            ])
            ->assertSessionHas('status', 'Administrator roles updated.');

        $this->assertTrue($member->fresh()->hasAdminRole('support_administrator'));
    }

    public function test_non_super_admin_cannot_assign_the_super_admin_role(): void
    {
        $supportRole = AdminRole::query()->where('slug', 'support_administrator')->firstOrFail();
        $managePermission = AdminPermission::query()->where('slug', 'admin.roles.manage')->firstOrFail();
        $supportRole->permissions()->attach($managePermission);

        $manager = $this->userWithTwoFactor('support_administrator')[0];
        $member = User::factory()->create();
        $superAdminRole = AdminRole::query()->where('slug', 'super_admin')->firstOrFail();

        $this->actingAs($manager, 'admin')
            ->post(route('admin.users.roles.sync'), [
                'email' => $member->email,
                'roles' => [$superAdminRole->getKey()],
            ])
            ->assertForbidden();

        $this->assertFalse($member->fresh()->hasAdminRole('super_admin'));
    }

    public function test_default_admin_permissions_are_limited_by_role(): void
    {
        $securityRole = AdminRole::query()->where('slug', 'security_administrator')->firstOrFail();
        $financeRole = AdminRole::query()->where('slug', 'finance_administrator')->firstOrFail();
        $auditorRole = AdminRole::query()->where('slug', 'read_only_auditor')->firstOrFail();

        $this->assertTrue($securityRole->permissions()->where('slug', 'admin.audit.view')->exists());
        $this->assertTrue($auditorRole->permissions()->where('slug', 'admin.finance.view')->exists());
        $this->assertFalse($auditorRole->permissions()->where('slug', 'admin.finance.manage')->exists());
        $this->assertFalse($financeRole->permissions()->where('slug', 'admin.content.manage')->exists());
    }

    public function test_last_super_admin_cannot_be_removed_or_suspended(): void
    {
        $admin = $this->userWithRole('super_admin');
        $accessManager = app(AdminAccessManager::class);

        try {
            $accessManager->syncUserRoles($admin, [], $admin);
            $this->fail('Removing the only Super Admin must be rejected.');
        } catch (ValidationException) {
            $this->assertTrue($admin->hasAdminRole('super_admin'));
        }

        try {
            $accessManager->suspendUser($admin, $admin);
            $this->fail('Suspending the only Super Admin must be rejected.');
        } catch (ValidationException) {
            $this->assertNull($admin->fresh()->admin_suspended_at);
        }
    }

    public function test_last_super_admin_cannot_be_suspended_through_the_admin_route(): void
    {
        $admin = $this->userWithTwoFactor('super_admin')[0];

        $this->actingAs($admin, 'admin')
            ->patch(route('admin.users.suspend', $admin))
            ->assertSessionHasErrors('status');

        $this->assertNull($admin->fresh()->admin_suspended_at);
    }

    public function test_super_admin_role_is_full_access_and_cannot_be_restricted(): void
    {
        $admin = $this->userWithRole('super_admin');
        $role = AdminRole::query()->where('slug', 'super_admin')->firstOrFail();
        $permission = AdminPermission::query()->where('slug', 'admin.access')->firstOrFail();

        $this->assertTrue($admin->hasPermissionTo('admin.security.manage'));
        $this->expectException(AuthorizationException::class);

        app(AdminAccessManager::class)->syncRolePermissions($role, [$permission->getKey()], $admin);
    }

    public function test_role_permission_changes_are_audited(): void
    {
        $admin = $this->userWithRole('super_admin');
        $role = AdminRole::query()->where('slug', 'support_administrator')->firstOrFail();
        $permissions = AdminPermission::query()
            ->whereIn('slug', ['admin.access', 'admin.support.view'])
            ->pluck('id')
            ->all();

        app(AdminAccessManager::class)->syncRolePermissions($role, $permissions, $admin);

        $this->assertDatabaseHas('admin_audit_logs', [
            'actor_id' => $admin->getKey(),
            'event' => 'admin.role.permissions_updated',
            'subject_id' => (string) $role->getKey(),
        ]);
    }

    public function test_owner_can_provision_the_first_super_admin_with_hidden_password_prompts(): void
    {
        $this->artisan('admin:create-super-admin')
            ->expectsQuestion('Name', 'Initial Owner')
            ->expectsQuestion('Email', 'owner@example.test')
            ->expectsQuestion('Password (input is hidden)', 'Development-Only-Password-42!')
            ->expectsQuestion('Confirm password (input is hidden)', 'Development-Only-Password-42!')
            ->assertExitCode(0);

        $admin = User::query()->where('email', 'owner@example.test')->firstOrFail();
        $this->assertTrue($admin->hasAdminRole('super_admin'));
        $this->assertDatabaseHas('admin_audit_logs', [
            'event' => 'admin.super_admin.provisioned',
            'subject_id' => (string) $admin->getKey(),
        ]);
    }

    private function userWithRole(string $roleSlug): User
    {
        $user = User::factory()->create();
        $role = AdminRole::query()->where('slug', $roleSlug)->firstOrFail();
        $user->adminRoles()->attach($role);

        return $user;
    }

    /**
     * @return array{User, string}
     */
    private function userWithTwoFactor(string $roleSlug): array
    {
        $user = $this->userWithRole($roleSlug);
        $secret = app(Google2FA::class)->generateSecretKey();
        $user->forceFill([
            'two_factor_secret' => Fortify::currentEncrypter()->encrypt($secret),
            'two_factor_recovery_codes' => Fortify::currentEncrypter()->encrypt(json_encode(['unused-recovery-code'], JSON_THROW_ON_ERROR)),
            'two_factor_confirmed_at' => now(),
        ])->save();

        return [$user, $secret];
    }
}
