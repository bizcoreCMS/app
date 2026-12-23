<?php

namespace Database\Seeders;

use App\Models\AdminPermission;
use App\Models\AdminRole;
use Illuminate\Database\Seeder;

class AdminAccessSeeder extends Seeder
{
    public function run(): void
    {
        $permissionDefinitions = [
            'admin.access' => ['Admin portal access', 'Access the administrator portal.'],
            'admin.overview.view' => ['View overview', 'View available administrator summaries.'],
            'admin.members.view' => ['View members', 'View member records and their administrator-visible details.'],
            'admin.members.manage' => ['Manage members', 'Create, update, invite, and remove member accounts.'],
            'admin.support.view' => ['View support', 'View support tickets and support operations.'],
            'admin.support.manage' => ['Manage support', 'Assign and update support tickets.'],
            'admin.finance.view' => ['View finance', 'View plan, billing, and financial records.'],
            'admin.finance.manage' => ['Manage finance', 'Manage plan and financial settings.'],
            'admin.content.view' => ['View content', 'View website and communication content.'],
            'admin.content.manage' => ['Manage content', 'Create and publish website and communication content.'],
            'admin.product.view' => ['View product', 'View application and developer records.'],
            'admin.product.manage' => ['Manage product', 'Manage applications and developer submissions.'],
            'admin.system.view' => ['View system', 'View system health and configuration.'],
            'admin.system.manage' => ['Manage system', 'Manage system configuration and operations.'],
            'admin.security.view' => ['View security', 'View security status and events.'],
            'admin.security.manage' => ['Manage security', 'Manage security configuration and response.'],
            'admin.roles.view' => ['View roles', 'View administrator roles and permissions.'],
            'admin.roles.manage' => ['Manage roles', 'Change administrator permissions and assignments.'],
            'admin.audit.view' => ['View audit logs', 'View administrator audit history.'],
        ];

        $viewPermissions = [
            'admin.overview.view',
            'admin.members.view',
            'admin.support.view',
            'admin.finance.view',
            'admin.content.view',
            'admin.product.view',
            'admin.system.view',
            'admin.security.view',
            'admin.roles.view',
            'admin.audit.view',
        ];

        $permissions = [];
        foreach ($permissionDefinitions as $slug => [$name, $description]) {
            $permissions[$slug] = AdminPermission::query()->updateOrCreate(
                ['slug' => $slug],
                ['name' => $name, 'description' => $description],
            );
        }

        $roleDefinitions = [
            'super_admin' => ['Super Admin', 'Full access to all administrator capabilities.', array_keys($permissions)],
            'system_administrator' => ['System Administrator', 'System configuration, operations, and member administration.', ['admin.access', 'admin.overview.view', 'admin.members.view', 'admin.members.manage', 'admin.system.view', 'admin.system.manage']],
            'support_administrator' => ['Support Administrator', 'Member support and ticket operations.', ['admin.access', 'admin.overview.view', 'admin.members.view', 'admin.support.view', 'admin.support.manage']],
            'finance_administrator' => ['Finance Administrator', 'Plans, billing, and financial operations.', ['admin.access', 'admin.overview.view', 'admin.finance.view', 'admin.finance.manage']],
            'content_administrator' => ['Content Administrator', 'Website and communication content.', ['admin.access', 'admin.overview.view', 'admin.content.view', 'admin.content.manage']],
            'developer_administrator' => ['Developer Administrator', 'Applications, integrations, and developer tools.', ['admin.access', 'admin.overview.view', 'admin.product.view', 'admin.product.manage', 'admin.system.view']],
            'security_administrator' => ['Security Administrator', 'Security operations and audit review.', ['admin.access', 'admin.overview.view', 'admin.security.view', 'admin.security.manage', 'admin.roles.view', 'admin.audit.view']],
            'read_only_auditor' => ['Read-only Auditor', 'Read-only access to administrator sections and audit history.', ['admin.access', ...$viewPermissions]],
        ];

        foreach ($roleDefinitions as $slug => [$name, $description, $permissionSlugs]) {
            $role = AdminRole::query()->firstOrCreate(
                ['slug' => $slug],
                ['name' => $name, 'description' => $description, 'is_system' => true],
            );

            if ($role->wasRecentlyCreated) {
                $role->permissions()->sync(
                    collect($permissionSlugs)->map(fn (string $permissionSlug) => $permissions[$permissionSlug]->getKey())->all(),
                );
            }
        }
    }
}
