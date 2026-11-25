<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserAccountSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Administrator KursusKu',
                'email' => 'admin@kursusku.test',
                'password' => Hash::make('Admin12345'),
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['username' => 'user'],
            [
                'name' => 'Pengguna KursusKu',
                'email' => 'user@kursusku.test',
                'password' => Hash::make('User12345'),
                'role' => 'user',
            ]
        );
    }
}
