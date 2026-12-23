<?php

namespace Tests\Feature;

use App\Models\AdminRole;
use App\Models\MembershipAddOn;
use App\Models\MembershipPlan;
use App\Models\PublicPage;
use App\Models\User;
use Database\Seeders\AdminAccessSeeder;
use Database\Seeders\PublicWebsiteSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Fortify\Fortify;
use Tests\TestCase;

class PublicWebsiteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(AdminAccessSeeder::class);
        $this->seed(PublicWebsiteSeeder::class);
    }

    public function test_public_pages_have_seo_and_legal_drafts_are_not_public(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Everything You Need. One Hub.')
            ->assertSee('name="description"', false)
            ->assertSee('rel="canonical"', false)
            ->assertSee('property="og:title"', false);

        $this->get('/about')->assertOk()->assertSee('About BIZCORE');
        $this->get('/privacy-policy')->assertNotFound();

        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertSee(route('public.pages.show', ['slug' => 'about']), false)
            ->assertDontSee('/privacy-policy');

        $this->get('/robots.txt')
            ->assertOk()
            ->assertSee('Disallow: /admin/')
            ->assertSee(route('public.sitemap'));
    }

    public function test_plan_prices_and_proposal_add_ons_are_loaded_from_the_database(): void
    {
        MembershipPlan::query()->where('code', 'starter')->update([
            'monthly_price_cents' => 1234,
        ]);
        MembershipAddOn::query()->where('code', 'seats-5')->update([
            'monthly_price_cents' => 2345,
        ]);

        $this->get('/plans')
            ->assertOk()
            ->assertSee('data-billing-frequency', false)
            ->assertSee('data-monthly-price="1234"', false)
            ->assertSee('$12.34')
            ->assertSee('$23.45/mo')
            ->assertSee('Proposal only')
            ->assertSee('Nothing in this section can be purchased.')
            ->assertSee('Annual savings compare twelve monthly payments with one annual payment.')
            ->assertSee('24-hour support level describes a first-reply target');
    }

    public function test_registration_is_blocked_until_the_owner_publishes_legal_pages(): void
    {
        $this->get('/register')
            ->assertOk()
            ->assertSee('Registration is paused')
            ->assertDontSee('Create account and start free trial');

        $this->post('/register', [
            'name' => 'New Member',
            'email' => 'new-member@example.test',
            'password' => 'Development-Only-Password-42!',
            'password_confirmation' => 'Development-Only-Password-42!',
            'terms' => '1',
        ])->assertSessionHasErrors('registration');

        $this->assertDatabaseMissing('users', ['email' => 'new-member@example.test']);
    }

    public function test_registration_starts_a_trial_and_records_policy_acceptance_after_publication(): void
    {
        $now = now()->startOfSecond();
        $this->travelTo($now);
        $owner = $this->userWithRole('super_admin');
        $this->publishLegalPagesForTest($owner);

        $this->get('/register')
            ->assertOk()
            ->assertSee('Create account and start free trial');

        $this->post('/register', [
            'name' => 'New Member',
            'email' => 'new-member@example.test',
            'password' => 'Development-Only-Password-42!',
            'password_confirmation' => 'Development-Only-Password-42!',
            'terms' => '1',
        ])->assertRedirect(route('public.home'))
            ->assertSessionHas('status');

        $member = User::query()->where('email', 'new-member@example.test')->firstOrFail();
        $this->assertAuthenticatedAs($member, 'web');
        $this->assertGuest('admin');
        $this->assertSame('trialing', $member->membership_status);
        $this->assertSame('free-trial', $member->membershipPlan->code);
        $this->assertSame($now->copy()->addDays(30)->toDateString(), $member->trial_ends_at->toDateString());
        $this->assertNotNull($member->terms_accepted_at);
        $this->assertNotNull($member->privacy_accepted_at);

        $this->post('/logout')->assertRedirect(route('public.home'));
        $this->assertGuest('web');
    }

    public function test_member_login_does_not_authenticate_the_admin_guard(): void
    {
        $member = User::factory()->create([
            'email' => 'member@example.test',
            'password' => 'Development-Only-Password-42!',
        ]);

        $this->post('/login', [
            'email' => $member->email,
            'password' => 'Development-Only-Password-42!',
        ])->assertRedirect(route('public.home'));

        $this->assertAuthenticatedAs($member, 'web');
        $this->assertGuest('admin');
        $this->get('/admin')->assertRedirect(route('login'));
    }

    public function test_public_content_requires_admin_content_permissions(): void
    {
        $member = User::factory()->create();
        $this->actingAs($member, 'web')
            ->get('/admin/content')
            ->assertRedirect(route('login'));

        $readOnlyAdmin = $this->adminWithTwoFactor('read_only_auditor');
        $this->actingAs($readOnlyAdmin, 'admin')
            ->get('/admin/content')
            ->assertOk()
            ->assertSee('Public content');

        $contentAdmin = $this->adminWithTwoFactor('content_administrator');
        $this->actingAs($contentAdmin, 'admin')
            ->get('/admin/content')
            ->assertOk()
            ->assertSee('Public content');
    }

    public function test_public_content_drafts_are_private_safe_and_only_live_after_publish(): void
    {
        $admin = $this->adminWithTwoFactor('content_administrator');
        $page = PublicPage::query()->where('slug', 'about')->firstOrFail();
        $originalTitle = $page->published_title;

        $this->actingAs($admin, 'admin')
            ->from(route('admin.content.edit', $page))
            ->put(route('admin.content.update', $page), [
                'navigation_label' => 'About',
                'navigation_order' => 10,
                'show_in_navigation' => '1',
                'draft_title' => 'Updated BIZCORE profile',
                'draft_meta_title' => 'Updated BIZCORE profile | BIZCORE',
                'draft_meta_description' => 'Updated information about BIZCORE.',
                'draft_content' => '<script>alert(1)</script>',
            ])->assertRedirect(route('admin.content.edit', $page));

        $this->get('/about')->assertOk()->assertSee($originalTitle);

        $this->get(route('admin.content.preview', $page))
            ->assertOk()
            ->assertSee('noindex, nofollow', false)
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)
            ->assertDontSee('<script>alert(1)</script>', false);

        $this->post(route('admin.content.publish', $page))
            ->assertRedirect(route('admin.content.edit', $page));

        $this->get('/about')
            ->assertOk()
            ->assertSee('Updated BIZCORE profile')
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)
            ->assertDontSee('<script>alert(1)</script>', false);
    }

    public function test_legal_drafts_require_super_admin_review_before_publication(): void
    {
        $contentAdmin = $this->adminWithTwoFactor('content_administrator');
        $page = PublicPage::query()->where('slug', 'privacy-policy')->firstOrFail();

        $this->actingAs($contentAdmin, 'admin')
            ->post(route('admin.content.publish', $page))
            ->assertSessionHasErrors('publish');

        $this->assertNull($page->fresh()->published_at);

        $this->put(route('admin.content.update', $page), [
            'navigation_label' => 'Privacy Policy',
            'navigation_order' => 110,
            'draft_title' => 'Privacy Policy',
            'draft_meta_title' => 'Privacy Policy | BIZCORE',
            'draft_meta_description' => 'Owner-reviewed privacy policy text.',
            'draft_content' => 'Owner-reviewed privacy policy text.',
        ])->assertRedirect();

        $this->post(route('admin.content.legal-review', $page), [
            'owner_reviewed' => '1',
        ])->assertForbidden();

        $owner = $this->adminWithTwoFactor('super_admin');
        $this->actingAs($owner, 'admin')
            ->post(route('admin.content.legal-review', $page), [
                'owner_reviewed' => '1',
            ])->assertRedirect(route('admin.content.edit', $page));

        $this->post(route('admin.content.publish', $page))
            ->assertRedirect(route('admin.content.edit', $page));

        $this->get('/privacy-policy')
            ->assertOk()
            ->assertSee('Privacy Policy');
    }

    private function userWithRole(string $roleSlug): User
    {
        $user = User::factory()->create();
        $role = AdminRole::query()->where('slug', $roleSlug)->firstOrFail();
        $user->adminRoles()->attach($role);

        return $user;
    }

    private function adminWithTwoFactor(string $roleSlug): User
    {
        $admin = $this->userWithRole($roleSlug);
        $admin->forceFill([
            'two_factor_secret' => Fortify::currentEncrypter()->encrypt('test-secret'),
            'two_factor_recovery_codes' => Fortify::currentEncrypter()->encrypt('[]'),
            'two_factor_confirmed_at' => now(),
        ])->save();

        return $admin;
    }

    private function publishLegalPagesForTest(User $owner): void
    {
        foreach (['terms', 'privacy-policy'] as $slug) {
            $page = PublicPage::query()->where('slug', $slug)->firstOrFail();
            $page->forceFill([
                'draft_title' => $slug,
                'draft_meta_title' => $slug.' | BIZCORE',
                'draft_meta_description' => 'Test policy text for this feature test.',
                'draft_content' => 'Test policy text for this feature test.',
                'published_title' => $slug,
                'published_meta_title' => $slug.' | BIZCORE',
                'published_meta_description' => 'Test policy text for this feature test.',
                'published_content' => 'Test policy text for this feature test.',
                'published_at' => now(),
                'published_by' => $owner->getKey(),
                'legal_reviewed_at' => now(),
                'legal_reviewed_by' => $owner->getKey(),
                'has_unpublished_changes' => false,
            ])->save();
        }
    }
}
