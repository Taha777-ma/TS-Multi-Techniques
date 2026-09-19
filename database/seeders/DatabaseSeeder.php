<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admins = [
            [
                'name' => env('ADMIN_NAME', 'Soufyan Baraka'),
                'email' => env('ADMIN_EMAIL', 'omarit724@gmail.com'),
                'password' => env('ADMIN_PASSWORD', 'change-this-password'),
            ],
            [
                'name' => env('OWNER_NAME', 'Owner TS Multi-Techniques'),
                'email' => env('OWNER_EMAIL', 'owner@ts-multi-techniques.ma'),
                'password' => env('OWNER_PASSWORD', 'change-this-password'),
            ],
        ];

        foreach ($admins as $admin) {
            User::updateOrCreate(
                ['email' => $admin['email']],
                [
                    'name' => $admin['name'],
                    'password' => Hash::make($admin['password']),
                    'role' => 'admin',
                ],
            );
        }
    }
}
