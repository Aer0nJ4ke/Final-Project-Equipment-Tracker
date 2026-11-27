<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\UserAcount;
use Illuminate\Support\Facades\Hash;

class UserAcountSeeder extends Seeder
{
    public function run(): void
    {
        UserAcount::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'System Administrator',
                'password' => Hash::make('Admin12345'),
                'role' => 'admin',
            ]
        );
    }
}