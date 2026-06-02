<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolesSeeder extends Seeder
{
    public function run(): void
    {
        $roles = ['Administrator', 'Manager', 'User'];
        foreach ($roles as $role) {
            Role::firstOrCreate(['name' => $role, 'guard_name' => 'web']);
        }

        $permissions = [
            'users.view', 'users.manage',
            'roles.manage',
            'media.view', 'media.manage',
            'settings.manage',
            'logs.view',
            'billing.manage',
        ];

        foreach ($permissions as $perm) {
            Permission::firstOrCreate(['name' => $perm, 'guard_name' => 'web']);
        }

        $admin = Role::where('name', 'Administrator')->first();
        $manager = Role::where('name', 'Manager')->first();
        $user = Role::where('name', 'User')->first();

        $admin?->givePermissionTo($permissions);

        $manager?->givePermissionTo([
            'users.view',
            'media.view', 'media.manage',
        ]);

        $user?->givePermissionTo([
            'media.view',
        ]);
    }
}
