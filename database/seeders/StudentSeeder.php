<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class StudentSeeder extends Seeder
{
    /**
     * Run the database seeders.
     */
    public function run(): void
    {
        DB::table('students')->insert([
            'uuid' => (string) Str::uuid(),
            'company_id' => 1,
            'name' => 'Max Student',
            'email' => Str::random(10).'@example.com',
            'phone' => '040-123456789',
        ]);
    }
}
