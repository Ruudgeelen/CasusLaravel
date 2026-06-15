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
        // User::factory(10)->create();

        User::updateOrCreate([
            'email' => 'admin@example.com',
        ], [
            'name' => 'Admin',
            'role' => User::ROLE_ADMIN,
            'password' => Hash::make('password'),
        ]);

        User::updateOrCreate([
            'email' => 'verzorger@example.com',
        ], [
            'name' => 'Verzorger',
            'role' => User::ROLE_VERZORGER,
            'password' => Hash::make('password'),
        ]);

        User::updateOrCreate([
            'email' => 'bezoeker@example.com',
        ], [
            'name' => 'Bezoeker',
            'role' => User::ROLE_BEZOEKER,
            'password' => Hash::make('password'),
        ]);
    }
}
