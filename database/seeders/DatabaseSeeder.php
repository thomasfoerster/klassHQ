<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use \App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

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
             'password' => Hash::make(Str::random(40)),
        ]);

        $this->call([
            CompanySeeder::class,
            StudentSeeder::class,
            GuardianSeeder::class,
            StudentAttendanceSeeder::class,
            InventorySeeder::class,
            StudentInventoryLendingSeeder::class,
            StudentTeachingAgreementSeeder::class,
            WaitingListEntriesSeeder::class,
        ]);
    }
}
