<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin user
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@pilipinas.ph',
            'password' => bcrypt('password'),
            'is_admin' => true,
        ]);

        // Create regular user
        User::create([
            'name' => 'Regular User',
            'email' => 'user@pilipinas.ph',
            'password' => bcrypt('password'),
            'is_admin' => false,
        ]);

        // Seed candidates
         $this->call([
        CandidateSeeder::class,
        ForumCategorySeeder::class,
    ]);
    }
}