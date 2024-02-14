<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use \App\Models\User;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
             'name' => 'Demo Teacher',
             'email' => 'teacher@example.com',
        ]);

        $this->call([
            CompanySeeder::class,
            StudentSeeder::class,
        ]);
    }
}
