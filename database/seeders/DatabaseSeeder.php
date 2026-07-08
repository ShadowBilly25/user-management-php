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
        User::create([
            'name' => 'Jean Mindjomin',
            'email' => 'jean@gmail.com',
            'phone' => '+229 01 23 45 67 89',
            'password' => Hash::make('password'),
        ]);

        User::create([
            'name' => 'Marie SOSSA',
            'email' => 'marie@gmail.com',
            'phone' => '+229 01 98 76 54 32',
            'password' => Hash::make('password'),
        ]);
    }
}
