<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            'view-users', 'edit-users', 'delete-users',
            'view-articles', 'create-articles', 'edit-articles', 'delete-articles',
            'publish-articles', 'manage-categories', 'manage-tags',
            'view-comments', 'moderate-comments',
            'view-roles', 'manage-roles', 'manage-permissions',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        $superAdminRole = Role::firstOrCreate(['name' => 'Super Admin', 'guard_name' => 'web']);
        $superAdminRole->syncPermissions(Permission::all());

        $adminRole = Role::firstOrCreate(['name' => 'Admin', 'guard_name' => 'web']);
        $adminRole->syncPermissions(Permission::all());

        $editorRole = Role::firstOrCreate(['name' => 'Editor', 'guard_name' => 'web']);
        $editorRole->syncPermissions([
            'view-articles', 'create-articles', 'edit-articles', 'publish-articles',
            'manage-categories', 'manage-tags', 'view-comments', 'moderate-comments',
        ]);

        $authorRole = Role::firstOrCreate(['name' => 'Reporter/Author', 'guard_name' => 'web']);
        $authorRole->syncPermissions(['view-articles', 'create-articles', 'edit-articles']);

        $moderatorRole = Role::firstOrCreate(['name' => 'Moderator', 'guard_name' => 'web']);
        $moderatorRole->syncPermissions(['view-articles', 'view-comments', 'moderate-comments']);

        $this->command->info('Roles and permissions seeded successfully.');
    }
}
