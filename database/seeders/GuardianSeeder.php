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
        $germanCities = [
            'Berlin' => [
                'postalCodes' => ['10115', '10117', '10119', '10178', '10179'],
                'areaCode' => '030'
            ],
            'Munich' => [
                'postalCodes' => ['80331', '80333', '80335', '80336', '80337'],
                'areaCode' => '089'
            ],
            'Hamburg' => [
                'postalCodes' => ['20095', '20097', '20099', '20144', '20146'],
                'areaCode' => '040'
            ],
            'Frankfurt' => [
                'postalCodes' => ['60306', '60308', '60310', '60311', '60313'],
                'areaCode' => '069'
            ],
            'Cologne' => [
                'postalCodes' => ['50667', '50668', '50670', '50672', '50674'],
                'areaCode' => '0221'
            ]
        ];

        $studentIds = DB::table('students')->pluck('id')->toArray();
        $companyId = DB::table('companies')->first()->id;

        foreach ($studentIds as $studentId) {
            $guardianCount = rand(1, 2);

            for ($i = 0; $i < $guardianCount; $i++) {
                $firstName = ['John', 'Maria', 'Peter', 'Anna', 'Michael', 'Sarah', 'Thomas', 'Laura'][rand(0, 7)];
                $lastName = ['Schmidt', 'Müller', 'Johnson', 'Smith', 'Garcia', 'Brown', 'Martin', 'Rossi'][rand(0, 7)];
                $name = $firstName . ' ' . $lastName;
                
                $city = array_keys($germanCities)[rand(0, 4)];
                $cityData = $germanCities[$city];
                
                $postalCode = $cityData['postalCodes'][rand(0, 4)];
                
                $phone = '+49 ' . $cityData['areaCode'] . ' ' . rand(1000000, 9999999);

                DB::table('guardians')->insert([
                    'uuid' => (string) Str::uuid(),
                    'company_id' => $companyId,
                    'student_id' => $studentId,
                    'name' => $name,
                    'email' => strtolower($firstName . '.' . $lastName) . '@klasshq.com',
                    'phone' => $phone,
                    'street' => 'Straße ' . rand(1, 100),
                    'zipcode' => $postalCode,
                    'city' => $city,
                    'countryCode' => 'DE',
                    'created_at' => (new \DateTimeImmutable())->format('Y-m-d H:i:s'),
                ]);
            }
        }
    }
}
