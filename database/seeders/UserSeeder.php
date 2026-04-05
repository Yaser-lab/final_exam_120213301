<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Seeder;
use App\Models\User;
class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */public function run(): void
    {

    User::create([
        'name' => 'Admin User',
        'email' => 'admin@test.com',
        'password' => Hash::make('password123'),
    ]);

    User::create([
        'name' => 'Manager User',
        'email' => 'manager@test.com',
        'password' => Hash::make('password123'),
    ]);

    User::create([
        'name' => 'Developer User',
        'email' => 'dev@test.com',
        'password' => Hash::make('password123'),
    ]);
    }