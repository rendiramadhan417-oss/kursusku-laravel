<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserAccountSeeder extends Seeder
{
    public function run(): void
    {
        // AKUN ADMIN
        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Administrator KursusKu',
                'email' => 'admin@kursusku.test',
                'password' => Hash::make('Admin12345'),
                'role' => 'admin',
            ]
        );

        // AKUN OPERATOR
        User::updateOrCreate(
            ['username' => 'operator'],
            [
                'name' => 'Operator KursusKu',
                'email' => 'operator@kursusku.test',
                'password' => Hash::make('Operator12345'),
                'role' => 'operator',
            ]
        );
    }
}
