<?php

namespace Database\Seeders;

use App\Models\User;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    // User::factory(10)->create();
    /*   $this->call([
           CategorySeeder::class,
           TypeSeeder::class,
            ProductsSeeder::class,
       ]);

           User::factory()->create([
               'name' => 'Test Admin',
               'email' => 'test@admin.com',
               'password' => Hash::make('123'),
               'role'=>'admin',
           ]);
            User::factory()->create([
               'name' => 'Test User',
               'email' => 'test@user.com',
               'password' => Hash::make('456'),
               'role'=>'user',
           ]);
           */


    public function run(): void
    {


        User::firstOrCreate(
            ['email' => 'test@example.com'], // Search criteria
            [
                'name' => 'Test User',
                'password' => Hash::make('123'), // Values used only if creating a new user
            ]
        );


        $this->call([
            RolePermissionSeeder::class,
        ]);




        $users = User::all();
        /*
        foreach($users as $user){
        if($user->role === 'admin'){
        $user->assignRole('admin');
        }
        else{
        $user->assignRole('user');
        }
        }*/
        $adminEmails = [
            'admin123@gmail.com',
            'admin456@gmail.com',
        ];

        //there is no users.role in table so use syncRoles not assignRole
        foreach (User::all() as $user) {

            if (in_array($user->email, $adminEmails)) {
                $user->syncRoles(['admin']);
            } else {
                $user->syncRoles(['user']);
            }

        }


    }

}
