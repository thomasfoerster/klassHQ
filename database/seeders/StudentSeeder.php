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
        $europeanAmericanNames = [
            'Emma Johnson',
            'Thomas Schmidt',
            'Sophie Martin',
            'Michael Williams',
            'Anna Müller',
            'David Garcia',
            'Marie Dubois',
            'James Smith',
            'Laura Rossi',
            'Alexander Brown'
        ];

        foreach ($europeanAmericanNames as $name) {
            $nameParts = explode(' ', $name);
            $firstName = $nameParts[0];
            $lastName = $nameParts[1];
            $email = strtolower(substr($firstName, 0, 1) . $lastName) . '@klasshq.com';

            $phone = '+' . rand(30, 49) . ' ' . rand(100, 999) . ' ' . rand(1000000, 9999999);

            DB::table('students')->insert([
                'uuid' => (string) Str::uuid(),
                'company_id' => 1,
                'name' => $name,
                'email' => $email,
                'phone' => $phone,
                'street' => 'Street ' . rand(1, 100),
                'zipcode' => rand(10000, 99999),
                'city' => ['Berlin', 'Munich', 'Hamburg', 'Frankfurt', 'Cologne'][rand(0, 4)],
                'countryCode' => 'DE',
                'created_at' => (new \DateTimeImmutable())->format('Y-m-d H:i:s'),
            ]);
        }
    }
}
