<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class GuardianSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $studentIds = DB::table('students')->pluck('id')->toArray();
        $companyId = DB::table('companies')->first()->id;
        
        foreach ($studentIds as $studentId) {
            $guardianCount = rand(1, 2);
            
            for ($i = 0; $i < $guardianCount; $i++) {
                $firstName = ['John', 'Maria', 'Peter', 'Anna', 'Michael', 'Sarah', 'Thomas', 'Laura'][rand(0, 7)];
                $lastName = ['Schmidt', 'Müller', 'Johnson', 'Smith', 'Garcia', 'Brown', 'Martin', 'Rossi'][rand(0, 7)];
                $name = $firstName . ' ' . $lastName;
                
                DB::table('guardians')->insert([
                    'uuid' => (string) Str::uuid(),
                    'company_id' => $companyId,
                    'student_id' => $studentId,
                    'name' => $name,
                    'email' => strtolower($firstName . '.' . $lastName) . '@example.com',
                    'phone' => '+' . rand(30, 49) . ' ' . rand(100, 999) . ' ' . rand(1000000, 9999999),
                    'street' => 'Street ' . rand(1, 100),
                    'zipcode' => rand(10000, 99999),
                    'city' => ['Berlin', 'Munich', 'Hamburg', 'Frankfurt', 'Cologne'][rand(0, 4)],
                    'countryCode' => 'DE',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}
