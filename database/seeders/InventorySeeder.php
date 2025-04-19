<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class InventorySeeder extends Seeder
{
    /**
     * Run the database seeders.
     */
    public function run(): void
    {
        $instruments = [
            [
                'name' => 'Acoustic Guitar',
                'description' => 'A classic acoustic guitar suitable for beginners.',
            ],
            [
                'name' => 'Electric Piano',
                'description' => 'Digital piano with weighted keys and multiple sound options.',
            ],
            [
                'name' => 'Violin',
                'description' => '4/4 size violin with case and bow.',
            ],
            [
                'name' => 'Flute',
                'description' => 'Silver-plated flute with case.',
            ],
            [
                'name' => 'Drum Set',
                'description' => 'Complete 5-piece drum set with cymbals and hardware.',
            ],
        ];

        foreach ($instruments as $instrument) {
            DB::table('inventories')->insert([
                'uuid' => Str::uuid(),
                'company_id' => 1,
                'name' => $instrument['name'],
                'description' => $instrument['description'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
