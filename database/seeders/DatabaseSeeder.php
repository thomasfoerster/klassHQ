<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use \App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
             'name' => 'Tom Teacher',
             'email' => 'post@bergcoder.de',
             'password' => Hash::make('geheim123'),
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
