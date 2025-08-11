<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::insert([
            [
                'name' => 'Test User 1',
                'email' => 'test1@gmail.com',
                'password' => Hash::make('12345678'),
                'role' => 'user',
            ],
            [
                'name' => 'Test User 2',
                'email' => 'test2@gmail.com',
                'password' => Hash::make('12345678'),
                'role' => 'user',
            ],
            [
                'name' => 'Test User 3',
                'email' => 'test3@gmail.com',
                'password' => Hash::make('12345678'),
                'role' => 'user',
            ],
            [
                'name' => 'Test User 4',
                'email' => 'test4@gmail.com',
                'password' => Hash::make('12345678'),
                'role' => 'user',
            ],
            [
                'name' => 'Test User 5',
                'email' => 'test5@gmail.com',
                'password' => Hash::make('12345678'),
                'role' => 'user',
            ],
            [
                'name' => 'Test Admin',
                'email' => 'admin@gmail.com',
                'password' => Hash::make('12345678'),
                'role' => 'admin',
            ],
        ]);
    }
}
