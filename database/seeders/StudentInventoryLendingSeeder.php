<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Student;
use App\Models\Inventory;
use Illuminate\Support\Str;

class StudentInventoryLendingSeeder extends Seeder
{
    /**
     * Run the database seeders.
     */
    public function run(): void
    {
        $students = Student::inRandomOrder()->limit(2)->get();

        $inventories = Inventory::inRandomOrder()->limit(3)->get();

        foreach ($students as $index => $student) {
            DB::table('student_inventory_lendings')->insert([
                'uuid' => (string) Str::uuid(),
                'company_id' => 1,
                'student_id' => $student->id,
                'inventory_id' => $inventories[$index]->id,
                'start_date' => now()->subDays(rand(1, 30)),
                'end_date' => now()->addDays(rand(1, 60)),
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        if ($students->count() > 0 && $inventories->count() > 2) {
            DB::table('student_inventory_lendings')->insert([
                'uuid' => (string) Str::uuid(),
                'company_id' => 1,
                'student_id' => $students[0]->id,
                'inventory_id' => $inventories[2]->id,
                'start_date' => now()->subDays(60),
                'end_date' => now()->subDays(30),
                'return_date' => now()->subDays(28),
                'return_comment' => 'Guter Zustand',
                'status' => 'completed',
                'created_at' => now()->subDays(60),
                'updated_at' => now()->subDays(28),
            ]);
        }
    }
}
