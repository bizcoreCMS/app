<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminPermission;
use App\Models\AdminRole;
use App\Models\User;
use App\Services\AdminAccessManager;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminRoleController extends Controller
{
    public function index(Request $request): View
    {
        $actor = $this->actor($request);
        $canManage = $actor->can('admin.roles.manage');

        return view('admin.roles.index', [
            'roles' => AdminRole::query()->with('permissions')->orderBy('name')->get(),
            'permissions' => AdminPermission::query()->orderBy('name')->get(),
            'adminUsers' => $canManage
                ? User::query()->whereHas('adminRoles')->with('adminRoles')->orderBy('name')->get()
                : collect(),
            'canManage' => $canManage,
            'canAssignSuperAdmin' => $actor->hasAdminRole('super_admin'),
        ]);
    }

    public function update(
        Request $request,
        AdminRole $role,
        AdminAccessManager $accessManager,
    ): RedirectResponse {
        $validated = $request->validate([
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['integer', 'distinct', 'exists:admin_permissions,id'],
        ]);

        $accessManager->syncRolePermissions(
            $role,
            array_map('intval', $validated['permissions'] ?? []),
            $this->actor($request),
        );

        return back()->with('status', 'Role permissions updated.');
    }

    public function syncUserRoles(
        Request $request,
        AdminAccessManager $accessManager,
    ): RedirectResponse {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:255'],
            'roles' => ['nullable', 'array'],
            'roles.*' => ['integer', 'distinct', 'exists:admin_roles,id'],
        ]);

        $user = User::query()
            ->whereRaw('LOWER(email) = ?', [Str::lower($validated['email'])])
            ->firstOrFail();

        $accessManager->syncUserRoles(
            $user,
            array_map('intval', $validated['roles'] ?? []),
            $this->actor($request),
        );

        return back()->with('status', 'Administrator roles updated.');
    }

    public function suspend(
        Request $request,
        User $user,
        AdminAccessManager $accessManager,
    ): RedirectResponse {
        abort_unless($user->adminRoles()->exists(), 404);

        $accessManager->suspendUser($user, $this->actor($request));

        return back()->with('status', 'Administrator access suspended.');
    }

    public function reinstate(
        Request $request,
        User $user,
        AdminAccessManager $accessManager,
    ): RedirectResponse {
        abort_unless($user->adminRoles()->exists(), 404);

        $accessManager->reinstateUser($user, $this->actor($request));

        return back()->with('status', 'Administrator access reinstated.');
    }

    private function actor(Request $request): User
    {
        $actor = $request->user('admin');
        abort_unless($actor instanceof User, 403);

        return $actor;
    }
}
