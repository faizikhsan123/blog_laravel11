<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // User default
        User::create([
            'name' => 'faiz',
            'username' => 'faiz-ikhsan',
            'email' => 'test@example.com',
            'email_verified_at' => now(),
            'password' => bcrypt('password'), // password
            'remember_token' => null,
        ]);

        // Tambah 10 user random
        User::factory(10)->create();
    }
}
