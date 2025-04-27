<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class WaitingListEntriesSeeder extends Seeder
{
    /**
     * Run the database seeders.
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

        $europeanAmericanNames = [
            'Tom Meyer',
            'Anne Martin',
            'David Hansen',
        ];

        foreach ($europeanAmericanNames as $name) {
            $nameParts = explode(' ', $name);
            $firstName = $nameParts[0];
            $lastName = $nameParts[1];
            $email = strtolower(substr($firstName, 0, 1) . $lastName) . '@klasshq.com';

            $city = array_keys($germanCities)[rand(0, 4)];
            $cityData = $germanCities[$city];

            $postalCode = $cityData['postalCodes'][rand(0, 4)];

            $phone = '+49 ' . $cityData['areaCode'] . ' ' . rand(1000000, 9999999);

            $lessons = [
                'Math',
                'English',
                'Piano Beginner',
                'Piano Advanced',
            ];

            DB::table('waiting_list_entries')->insert([
                'uuid' => (string) Str::uuid(),
                'company_id' => 1,
                'name' => $name,
                'email' => $email,
                'phone' => $phone,
                'street' => 'Straße ' . rand(1, 100),
                'zipcode' => $postalCode,
                'city' => $city,
                'country_code' => 'DE',
                'teaching_lesson' => $lessons[array_rand($lessons)],
                'created_at' => (new \DateTimeImmutable())->format('Y-m-d H:i:s'),
            ]);
        }
    }
}
