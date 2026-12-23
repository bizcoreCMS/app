<?php

namespace App\Services;

use App\Models\AdminPermission;
use App\Models\AdminRole;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AdminAccessManager
{
    public function __construct(private readonly AdminAuditLogger $auditLogger) {}

    /**
     * @param  list<int>  $roleIds
     */
    public function syncUserRoles(User $target, array $roleIds, User $actor): void
    {
        DB::transaction(function () use ($target, $roleIds, $actor): void {
            $this->ensureCanManage($actor);

            $superAdminRole = AdminRole::query()
                ->where('slug', 'super_admin')
                ->lockForUpdate()
                ->firstOrFail();

            $user = User::query()->lockForUpdate()->findOrFail($target->getKey());
            $roles = AdminRole::query()->whereKey(array_unique($roleIds))->get();

            if ($roles->count() !== count(array_unique($roleIds))) {
                throw ValidationException::withMessages([
                    'roles' => 'One or more selected administrator roles are unavailable.',
                ]);
            }

            $requestedSuperAdmin = $roles->contains('id', $superAdminRole->getKey());
            if ($requestedSuperAdmin && ! $actor->hasAdminRole('super_admin')) {
                throw new AuthorizationException('Only a Super Admin can assign the Super Admin role.');
            }

            $currentlySuperAdmin = $user->hasAdminRole('super_admin');
            if ($currentlySuperAdmin && ! $requestedSuperAdmin) {
                $superAdminCount = $superAdminRole->users()->count();
                $activeSuperAdminCount = $superAdminRole->users()
                    ->whereNull('admin_suspended_at')
                    ->count();

                if ($superAdminCount <= 1 ||
                    ($user->admin_suspended_at === null && $activeSuperAdminCount <= 1)) {
                    throw ValidationException::withMessages([
                        'roles' => 'The last active Super Admin cannot be removed.',
                    ]);
                }
            }

            $user->adminRoles()->sync($roles->modelKeys());

            $this->auditLogger->record($actor, 'admin.user.roles_updated', $user, [
                'role_slugs' => $roles->pluck('slug')->all(),
            ]);
        });
    }

    /**
     * @param  list<int>  $permissionIds
     */
    public function syncRolePermissions(AdminRole $target, array $permissionIds, User $actor): void
    {
        DB::transaction(function () use ($target, $permissionIds, $actor): void {
            $this->ensureCanManage($actor);

            $role = AdminRole::query()->lockForUpdate()->findOrFail($target->getKey());

            if ($role->slug === 'super_admin') {
                throw new AuthorizationException('Super Admin permissions cannot be restricted.');
            }

            $permissions = AdminPermission::query()
                ->whereKey(array_unique($permissionIds))
                ->get();

            if ($permissions->count() !== count(array_unique($permissionIds))) {
                throw ValidationException::withMessages([
                    'permissions' => 'One or more selected permissions are unavailable.',
                ]);
            }

            $role->permissions()->sync($permissions->modelKeys());

            $this->auditLogger->record($actor, 'admin.role.permissions_updated', $role, [
                'permission_slugs' => $permissions->pluck('slug')->all(),
            ]);
        });
    }

    public function suspendUser(User $target, User $actor): void
    {
        DB::transaction(function () use ($target, $actor): void {
            $this->ensureCanManage($actor);

            $superAdminRole = AdminRole::query()
                ->where('slug', 'super_admin')
                ->lockForUpdate()
                ->firstOrFail();
            $user = User::query()->lockForUpdate()->findOrFail($target->getKey());

            if (! $user->adminRoles()->exists()) {
                throw ValidationException::withMessages([
                    'status' => 'Only an administrator account can be suspended here.',
                ]);
            }

            if ($user->admin_suspended_at !== null) {
                return;
            }

            if ($user->hasAdminRole('super_admin') &&
                $superAdminRole->users()->whereNull('admin_suspended_at')->count() <= 1) {
                throw ValidationException::withMessages([
                    'status' => 'The last active Super Admin cannot be suspended.',
                ]);
            }

            $user->forceFill(['admin_suspended_at' => now()])->save();

            $this->auditLogger->record($actor, 'admin.user.suspended', $user);
        });
    }

    public function reinstateUser(User $target, User $actor): void
    {
        DB::transaction(function () use ($target, $actor): void {
            $this->ensureCanManage($actor);

            $user = User::query()->lockForUpdate()->findOrFail($target->getKey());

            if (! $user->adminRoles()->exists()) {
                throw ValidationException::withMessages([
                    'status' => 'Only an administrator account can be reinstated here.',
                ]);
            }

            if ($user->admin_suspended_at === null) {
                return;
            }

            $user->forceFill(['admin_suspended_at' => null])->save();

            $this->auditLogger->record($actor, 'admin.user.reinstated', $user);
        });
    }

    private function ensureCanManage(User $actor): void
    {
        if ($actor->admin_suspended_at !== null || ! $actor->can('admin.roles.manage')) {
            throw new AuthorizationException('You are not allowed to manage administrator access.');
        }
    }
}
