<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions =
            [
                'view products',
                'view price',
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
        //the below inerprets as select admin and web from roles
        //     $admin = Role::firstOrFail(['name' => 'admin', 'guard_name' => 'web']);
        $admin = Role::where('name', 'admin')
            ->where('guard_name', 'web')
            ->firstOrFail();


        $manager = Role::where('name', 'manager')
            ->where('guard_name', 'web')
            ->firstOrFail();

        $user = Role::where('name', 'user')
            ->where('guard_name', 'web')
            ->firstOrFail();


        $admin->syncPermissions(['view products', 'view price', 'create products', 'edit products', 'delete products',]);
        $manager->syncPermissions(['view products', 'view price', 'create products', 'edit products',]);
        $user->syncPermissions(['view products',]);
    }
}
