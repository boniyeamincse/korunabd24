<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class RoleAndUserSeeder extends Seeder
{
    /**
     * Seed default roles and demo users.
     */
    public function run(): void
    {
        $roles = [
            'Super Admin',
            'Admin',
            'Editor',
            'Reporter/Author',
            'Moderator',
        ];

        foreach ($roles as $roleName) {
            Role::firstOrCreate([
                'name' => $roleName,
                'guard_name' => 'web',
            ]);

            $emailSlug = strtolower(str_replace([' ', '/'], ['.', '.'], $roleName));

            $user = User::firstOrCreate(
                ['email' => $emailSlug.'@news.local'],
                [
                    'name' => $roleName,
                    'password' => Hash::make('password'),
                    'email_verified_at' => now(),
                ]
            );

            if (! $user->hasRole($roleName)) {
                $user->assignRole($roleName);
            }
        }
    }
}
