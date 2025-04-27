<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class CompanySeeder extends Seeder
{
    /**
     * Run the database seeders.
     */
    public function run(): void
    {
        DB::table('companies')->insert([
            'user_id' => 1,
            'name' => 'Music Studio 21',
            'street' => 'Musikstraße 42',
            'zipcode' => '12345',
            'city' => 'Berlin',
            'country_code' => 'DE',
            'vat_id' => 'DE123456789',
            'created_at' => (new \DateTimeImmutable())->format('Y-m-d H:i:s'),
        ]);
    }
}
