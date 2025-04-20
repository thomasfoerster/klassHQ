<?php

namespace Database\Factories;

use App\Models\Company;
use App\Models\Student;
use App\Models\StudentTeachingAgreement;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\StudentTeachingAgreement>
 */
class StudentTeachingAgreementFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = StudentTeachingAgreement::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $today = Carbon::today();
        
        return [
            'uuid' => Str::uuid(),
            'title' => fake()->randomElement(['Geige', 'Klavier', 'Cello', 'Gesang', 'Gitarre', 'Schlagzeug']) . ' ' . 
                      fake()->randomElement(['Anfänger', 'Fortgeschrittene', 'Erwachsene', 'Kinder']),
            'start_date' => $today->copy()->subDays(7),
            'end_date' => $today->copy()->addDays(30),
            'interval' => 'weekly',
            'weekday' => fake()->numberBetween(0, 6), // 0 = Sunday, 1 = Monday, etc.
            'time' => $today->copy()->setHour(fake()->numberBetween(9, 18))->setMinute(fake()->randomElement([0, 15, 30, 45])),
            'duration' => fake()->randomElement([15, 30, 45, 60, 90, 120]),
            'student_id' => Student::factory(),
            'company_id' => Company::factory(),
        ];
    }
}
