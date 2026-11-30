<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@kesaria.com'],
            [
                'name'     => 'KTC Admin',
                'password' => Hash::make('kings@123'),
            ]
        );
    }
}
