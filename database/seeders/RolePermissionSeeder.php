<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        /*
        |--------------------------------------------------------------------------
        | Permissions
        |--------------------------------------------------------------------------
        */

        $permissions = [
            'view users',
            'create users',
            'edit users',
            'delete users',

            'view services',
            'create services',
            'edit services',
            'delete services',
    'view price',
                'view products',
        'create products',
        'edit products',
        'delete products',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'web',
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Roles
        |--------------------------------------------------------------------------
        */

        $admin = Role::firstOrCreate([
            'name' => 'admin',
            'guard_name' => 'web',
        ]);

        $manager = Role::firstOrCreate([
            'name' => 'manager',
            'guard_name' => 'web',
        ]);

        $user = Role::firstOrCreate([
            'name' => 'user',
            'guard_name' => 'web',
        ]);



        $admin->syncPermissions([
            'view users',
            'create users',
            'edit users',
            'delete users',


            'view services',
            'create services',
            'edit services',
            'delete services',
            'view products',
            'view price',
            'create products',
            'edit products',
            'delete products'
        ]);

        /*
        |--------------------------------------------------------------------------
        | Manager permissions
        |--------------------------------------------------------------------------
        */

        $manager->syncPermissions([
            'view users',
            'create users',
            'edit users',

            'view services',
            'create services',
            'edit services',
            'view products',
            'view price',
            'create products',
            'edit products',

        ]);

        $user->syncPermissions([
            'view services',
            'view users',
            'view products',

        ]);
    }
}
