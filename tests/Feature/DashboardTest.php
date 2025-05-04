<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\Student;
use App\Models\StudentTeachingAgreement;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that the dashboard displays correctly.
     */
    public function test_dashboard_displays_correctly(): void
    {
        $user = User::factory()->create();
        $company = Company::factory()->create([
            'user_id' => $user->id,
        ]);

        $student = Student::factory()->create([
            'company_id' => $company->id,
            'name' => 'Test Student',
        ]);

        $today = Carbon::today();
        $weekday = $today->dayOfWeek;
        
        StudentTeachingAgreement::factory()->create([
            'company_id' => $company->id,
            'student_id' => $student->id,
            'title' => 'Test Agreement',
            'start_date' => $today->copy()->subDays(7),
            'end_date' => $today->copy()->addDays(30),
            'weekday' => $weekday,
            'time' => $today->copy()->setHour(14)->setMinute(30),
            'duration' => 45,
            'interval' => 'weekly',
        ]);

        $response = $this
            ->actingAs($user)
            ->get(route('dashboard'));

        $response->assertStatus(200);
        $response->assertSee('Test Agreement');
        $response->assertSee('Test Student');
        $response->assertSee('45min');
        $response->assertSee('14:30');
    }

    /**
     * Test that the dashboard navigation works correctly.
     */
    public function test_dashboard_navigation_works(): void
    {
        $user = User::factory()->create();
        $company = Company::factory()->create([
            'user_id' => $user->id,
        ]);

        $response = $this
            ->actingAs($user)
            ->get(route('dashboard', ['week_offset' => 1]));

        $response->assertStatus(200);
        $response->assertSee('Show Current Week');

        $response = $this
            ->actingAs($user)
            ->get(route('dashboard', ['week_offset' => -1]));

        $response->assertStatus(200);
        $response->assertSee('Show Current Week');

        $response = $this
            ->actingAs($user)
            ->get(route('dashboard'));

        $response->assertStatus(200);
        $response->assertDontSee('Show Current Week'); // Current week doesn't show the button
    }
}
