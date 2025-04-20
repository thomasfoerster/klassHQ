<?php

namespace Database\Seeders;

use App\Models\Student;
use App\Models\StudentTeachingAgreement;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class StudentTeachingAgreementSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $students = Student::all();
        $weekdays = [1, 2, 3, 4, 5]; // Monday to Friday
        $intervals = ['weekly', 'biweekly', 'monthly'];
        $durations = [15, 30, 45, 60, 90, 120];
        $titles = [
            'Geige Anfänger Erwachsene',
            'Klavier Fortgeschrittene',
            'Gitarre Anfänger Kinder',
            'Gesang Fortgeschrittene',
            'Schlagzeug Anfänger',
            'Flöte Mittelstufe',
            'Cello Anfänger'
        ];

        foreach ($students as $student) {
            StudentTeachingAgreement::create([
                'uuid' => (string) Str::uuid(),
                'company_id' => 1,
                'student_id' => $student->id,
                'title' => $titles[array_rand($titles)],
                'start_date' => Carbon::now()->subMonths(rand(1, 6)),
                'end_date' => Carbon::now()->addMonths(rand(1, 12)),
                'interval' => $intervals[array_rand($intervals)],
                'weekday' => $weekdays[array_rand($weekdays)],
                'time' => sprintf('%02d:%02d:00', rand(8, 19), rand(0, 3) * 15),
                'duration' => $durations[array_rand($durations)],
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]);

            StudentTeachingAgreement::create([
                'uuid' => (string) Str::uuid(),
                'company_id' => 1,
                'student_id' => $student->id,
                'title' => $titles[array_rand($titles)],
                'start_date' => Carbon::now()->subYears(1)->subMonths(rand(1, 6)),
                'end_date' => Carbon::now()->subMonths(rand(1, 3)),
                'interval' => $intervals[array_rand($intervals)],
                'weekday' => $weekdays[array_rand($weekdays)],
                'time' => sprintf('%02d:%02d:00', rand(8, 19), rand(0, 3) * 15),
                'duration' => $durations[array_rand($durations)],
                'created_at' => Carbon::now()->subYears(1),
                'updated_at' => Carbon::now()->subMonths(rand(1, 3)),
            ]);
        }
    }
}
