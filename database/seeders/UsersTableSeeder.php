<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UsersTableSeeder extends Seeder
{
    public function run()
    {
        // admin example
        User::create([
            'name' => 'Admin SmartFlood',
            'email' => 'admin@smartflood.test',
            'password' => Hash::make('admin12345'),
            'role' => 'admin'
        ]);

        // normal user example
        User::create([
            'name' => 'Regular User',
            'email' => 'user@smartflood.test',
            'password' => Hash::make('user12345'),
            'role' => 'user'
        ]);
    }
}
