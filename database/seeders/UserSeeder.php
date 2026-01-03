<?php

namespace Database\Seeders;

use App\Models\User;
use illuminate\Support\Str;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // User::truncate();
        // User::create([
        //     'name' => 'admin rpa',
        //     'role' => 'admin',
        //     'email' => 'rpa@gmail.com',
        //     'password' => bcrypt('adminpik10'),
        //     'remember_token' => Str::random(60),
        // ]);
        User::truncate();
        User::create([
            'name' => 'Admin',
            'level' => 'admin',
            'email' => 'adminrpa@gmail.com',
            'password' => bcrypt('adminpik12'),
            'remember_token' => Str::random(60),
        ]);
    }
}
