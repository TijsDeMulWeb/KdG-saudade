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
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $rolePermissions = [
            'user' => ['use app', 'be discoverable'],
            'venue' => ['manage venue'],
            'admin' => ['use app', 'access admin panel'],
        ];

        foreach ($rolePermissions as $roleName => $permissionNames) {
            foreach ($permissionNames as $permissionName) {
                Permission::findOrCreate($permissionName);
            }

            Role::findOrCreate($roleName)->syncPermissions($permissionNames);
        }
    }
}
