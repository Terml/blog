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
        $users = [
            [
                'login' => 'User1',
                'password' => Hash::make('password'),
            ],
            [
                'login' => 'User2',
                'password' => Hash::make('password'),
            ],
            [
                'login' => 'User3',
                'password' => Hash::make('password'),
            ],
            [
                'login' => 'User4',
                'password' => Hash::make('password'),
            ],
            [
                'login' => 'User5',
                'password' => Hash::make('password'),
            ],
        ];

        foreach ($users as $userData) {
            User::create($userData);
        }
    }
}
