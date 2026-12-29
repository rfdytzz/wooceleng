<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Admin Wooceleng',
            'email' => 'admin@wooceleng.test',
            'password' => 'admin123',
            'role' => 'admin'
        ]);

        User::create([
            'name' => 'John Doe',
            'email' => 'john@wooceleng.test',
            'password' => 'john123',
            'role' => 'user'
        ]);
    }
}
