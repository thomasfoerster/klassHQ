<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class StudentAttendanceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $students = \App\Models\Student::all();
        $notes = [
            'Good progress',
            'Noten lesen üben',
            'Homework completed',
            'Needs more practice',
            'Excellent participation',
            'Showed improvement',
            'Struggled with new material',
            'Very attentive',
            'Distracted during lesson',
            'Prepared well for class'
        ];

        foreach ($students as $student) {
            $attendedCount = rand(5, 7);
            for ($i = 0; $i < $attendedCount; $i++) {
                \App\Models\StudentAttendance::create([
                    'uuid' => (string) Str::uuid(),
                    'company_id' => 1,
                    'student_id' => $student->id,
                    'date' => now()->subDays(rand(1, 60))->format('Y-m-d'),
                    'time' => sprintf('%02d:%02d:00', rand(8, 18), rand(0, 11) * 5),
                    'status' => 'attended',
                    'notes' => $notes[array_rand($notes)],
                ]);
            }

            $excusedCount = rand(2, 3);
            for ($i = 0; $i < $excusedCount; $i++) {
                \App\Models\StudentAttendance::create([
                    'uuid' => (string) Str::uuid(),
                    'company_id' => 1,
                    'student_id' => $student->id,
                    'date' => now()->subDays(rand(1, 60))->format('Y-m-d'),
                    'time' => sprintf('%02d:%02d:00', rand(8, 18), rand(0, 11) * 5),
                    'status' => 'excused',
                    'notes' => 'Excused absence: ' . ['Sick', 'Family event', 'Doctor appointment', 'Travel'][array_rand(['Sick', 'Family event', 'Doctor appointment', 'Travel'])],
                ]);
            }

            \App\Models\StudentAttendance::create([
                'uuid' => (string) Str::uuid(),
                'company_id' => 1,
                'student_id' => $student->id,
                'date' => now()->subDays(rand(1, 60))->format('Y-m-d'),
                'time' => sprintf('%02d:%02d:00', rand(8, 18), rand(0, 11) * 5),
                'status' => 'unexcused',
                'notes' => 'No notification received',
            ]);
        }
    }
}
