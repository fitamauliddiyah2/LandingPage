<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        if (User::count() === 0) {
            User::create([
                'name'     => 'Admin',
                'email'    => 'admin@gmail.com',
                'password' => Hash::make('admin123'),
            ]);
        }
    }
}
