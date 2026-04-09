<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            'incidents.create',
            'incidents.view-own',
            'incidents.view-all',
            'incidents.view-any',
            'incidents.update',
            'incidents.delete',
            'incidents.assign',
            'incidents.export',
            'users.view',
            'users.create',
            'users.update',
            'users.delete',
            'organizations.manage',
            'audit-logs.view',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        $superAdmin = Role::firstOrCreate(['name' => 'super_admin']);
        $superAdmin->givePermissionTo(Permission::all());

        $admin = Role::firstOrCreate(['name' => 'admin']);
        $admin->givePermissionTo([
            'incidents.create',
            'incidents.view-own',
            'incidents.view-all',
            'incidents.update',
            'incidents.assign',
            'incidents.export',
            'users.view',
            'audit-logs.view',
        ]);

        $user = Role::firstOrCreate(['name' => 'user']);
        $user->givePermissionTo([
            'incidents.create',
            'incidents.view-own',
        ]);
    }
}
