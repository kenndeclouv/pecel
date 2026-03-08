<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PermissionSeeder extends Seeder
{
    /**
     * Permissions grouped by module using the "module:action" convention.
     * To add a new module in the future, simply add a new group here —
     * no other code needs to change.
     */
    private array $permissions = [
        'roles' => [
            'roles:view',
            'roles:create',
            'roles:edit',
            'roles:delete',
        ],
        'users' => [
            'users:view',
            'users:create',
            'users:edit',
            'users:delete',
        ],
        'categories' => [
            'categories:view',
            'categories:create',
            'categories:edit',
            'categories:delete',
        ],
        'products' => [
            'products:view',
            'products:create',
            'products:edit',
            'products:delete',
        ],
        'orders' => [
            'orders:view',    // see own orders (user side)
            'orders:create',  // place new orders
            'orders:manage',  // full admin access (all orders, status, delete)
        ],
    ];

    public function run(): void
    {
        // Create all permissions
        foreach ($this->permissions as $module => $actions) {
            foreach ($actions as $permission) {
                Permission::firstOrCreate([
                    'name' => $permission,
                    'guard_name' => 'web',
                ]);
            }
        }

        // Create (or fetch) super-admin role and give it every permission
        $superAdmin = Role::firstOrCreate([
            'name' => 'super-admin',
            'guard_name' => 'web',
        ]);
        $superAdmin->syncPermissions(Permission::all());

        // Assign super-admin to the first user (created in DatabaseSeeder)
        $firstUser = User::first();
        if ($firstUser && !$firstUser->hasRole('super-admin')) {
            $firstUser->assignRole('super-admin');
        }

        $user = Role::firstOrCreate([
            'name' => 'user',
            'guard_name' => 'web',
        ]);
        $user->syncPermissions([
            'orders:view',
            'orders:create',
        ]);

        $admin = Role::firstOrCreate([
            'name' => 'admin',
            'guard_name' => 'web',
        ]);
        $admin->syncPermissions([
            'orders:view',
            'orders:create',
            'orders:manage',
            'products:view',
            'products:create',
            'products:edit',
            'products:delete',
            'categories:view',
            'categories:create',
            'categories:edit',
            'categories:delete',
        ]);

        $this->command->info('✅  Permissions and roles seeded.');
    }
}
