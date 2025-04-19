<?php

namespace Database\Factories;

use App\Models\Company;
use App\Models\Guardian;
use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Guardian>
 */
class GuardianFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Guardian::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'uuid' => Str::uuid(),
            'name' => fake()->name(),
            'email' => fake()->optional(0.8)->safeEmail(),
            'phone' => fake()->optional(0.7)->phoneNumber(),
            'street' => fake()->optional(0.6)->streetAddress(),
            'zipcode' => fake()->optional(0.6)->postcode(),
            'city' => fake()->optional(0.6)->city(),
            'countryCode' => 'DE',
            'student_id' => Student::factory(),
            'company_id' => Company::factory(),
        ];
    }
}
