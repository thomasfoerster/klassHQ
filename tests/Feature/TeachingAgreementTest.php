<?php

namespace Tests\Feature;

use App\Models\Student;
use App\Models\StudentTeachingAgreement;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TeachingAgreementTest extends TestCase
{
    use RefreshDatabase;

    public function test_teaching_agreement_can_be_created(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $company = \App\Models\Company::create([
            'user_id' => $user->id,
            'name' => 'Test Company',
        ]);

        $student = Student::create([
            'uuid' => \Illuminate\Support\Str::uuid(),
            'company_id' => $company->id,
            'name' => 'Test Student',
            'email' => 'test@example.com',
            'phone' => '123456789',
        ]);

        $response = $this->post(route('teaching-agreements.store'), [
            'uuid' => \Illuminate\Support\Str::uuid(),
            'company_id' => $company->id,
            'student_id' => $student->id,
            'title' => 'Violin Beginner',
            'start_date' => Carbon::now()->subDays(10)->format('Y-m-d'),
            'end_date' => Carbon::now()->addDays(30)->format('Y-m-d'),
            'interval' => 'weekly',
            'weekday' => 1,
            'time' => '14:00',
            'duration' => 45,
        ]);

        $response->assertRedirect(route('students.show', $student->uuid));
        $this->assertDatabaseHas('student_teaching_agreements', [
            'company_id' => $company->id,
            'student_id' => $student->id,
            'title' => 'Violin Beginner',
            'interval' => 'weekly',
            'weekday' => 1,
            'duration' => 45,
        ]);
    }

    public function test_teaching_agreement_can_be_updated(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $company = \App\Models\Company::create([
            'user_id' => $user->id,
            'name' => 'Test Company',
        ]);

        $student = Student::create([
            'uuid' => \Illuminate\Support\Str::uuid(),
            'company_id' => $company->id,
            'name' => 'Test Student',
            'email' => 'test@example.com',
            'phone' => '123456789',
        ]);

        $agreement = StudentTeachingAgreement::create([
            'uuid' => \Illuminate\Support\Str::uuid(),
            'company_id' => $company->id,
            'student_id' => $student->id,
            'title' => 'Violin Beginner',
            'start_date' => Carbon::now()->subDays(10),
            'end_date' => Carbon::now()->addDays(30),
            'interval' => 'weekly',
            'weekday' => 1,
            'time' => '14:00',
            'duration' => 45,
        ]);

        $response = $this->put(route('teaching-agreements.update', $agreement->uuid), [
            'title' => 'Violin Advanced',
            'start_date' => Carbon::now()->subDays(5)->format('Y-m-d'),
            'end_date' => Carbon::now()->addDays(60)->format('Y-m-d'),
            'interval' => 'biweekly',
            'weekday' => 2,
            'time' => '15:30',
            'duration' => 60,
        ]);

        $response->assertRedirect(route('students.show', $student->uuid));
        $this->assertDatabaseHas('student_teaching_agreements', [
            'id' => $agreement->id,
            'uuid' => $agreement->uuid,
            'title' => 'Violin Advanced',
            'interval' => 'biweekly',
            'weekday' => 2,
            'duration' => 60,
        ]);
    }

    public function test_teaching_agreement_can_be_deleted(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $company = \App\Models\Company::create([
            'user_id' => $user->id,
            'name' => 'Test Company',
        ]);

        $student = Student::create([
            'uuid' => \Illuminate\Support\Str::uuid(),
            'company_id' => $company->id,
            'name' => 'Test Student',
            'email' => 'test@example.com',
            'phone' => '123456789',
        ]);

        $agreement = StudentTeachingAgreement::create([
            'uuid' => \Illuminate\Support\Str::uuid(),
            'company_id' => $company->id,
            'student_id' => $student->id,
            'title' => 'Violin Beginner',
            'start_date' => Carbon::now()->subDays(10),
            'end_date' => Carbon::now()->addDays(30),
            'interval' => 'weekly',
            'weekday' => 1,
            'time' => '14:00',
            'duration' => 45,
        ]);

        $response = $this->delete(route('teaching-agreements.destroy', $agreement->uuid));

        $response->assertRedirect(route('students.show', $student->uuid));
        $this->assertDatabaseMissing('student_teaching_agreements', [
            'uuid' => $agreement->uuid,
        ]);
    }

    public function test_teaching_agreement_isActive_method(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $company = \App\Models\Company::create([
            'user_id' => $user->id,
            'name' => 'Test Company',
        ]);

        $student = Student::create([
            'uuid' => \Illuminate\Support\Str::uuid(),
            'company_id' => $company->id,
            'name' => 'Test Student',
            'email' => 'test@example.com',
            'phone' => '123456789',
        ]);

        $activeAgreement = StudentTeachingAgreement::create([
            'uuid' => \Illuminate\Support\Str::uuid(),
            'company_id' => $company->id,
            'student_id' => $student->id,
            'title' => 'Active Agreement',
            'start_date' => Carbon::now()->subDays(10),
            'end_date' => Carbon::now()->addDays(30),
            'interval' => 'weekly',
            'weekday' => 1,
            'time' => '14:00',
            'duration' => 45,
        ]);

        $completedAgreement = StudentTeachingAgreement::create([
            'uuid' => \Illuminate\Support\Str::uuid(),
            'company_id' => $company->id,
            'student_id' => $student->id,
            'title' => 'Completed Agreement',
            'start_date' => Carbon::now()->subDays(60),
            'end_date' => Carbon::now()->subDays(10),
            'interval' => 'weekly',
            'weekday' => 2,
            'time' => '15:00',
            'duration' => 30,
        ]);

        $futureAgreement = StudentTeachingAgreement::create([
            'uuid' => \Illuminate\Support\Str::uuid(),
            'company_id' => $company->id,
            'student_id' => $student->id,
            'title' => 'Future Agreement',
            'start_date' => Carbon::now()->addDays(10),
            'end_date' => Carbon::now()->addDays(60),
            'interval' => 'weekly',
            'weekday' => 3,
            'time' => '16:00',
            'duration' => 60,
        ]);

        $this->assertTrue($activeAgreement->isActive());
        $this->assertFalse($completedAgreement->isActive());
        $this->assertFalse($futureAgreement->isActive());
    }

    public function test_student_has_teaching_agreements_relationship(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $company = \App\Models\Company::create([
            'user_id' => $user->id,
            'name' => 'Test Company',
        ]);

        $student = Student::create([
            'uuid' => \Illuminate\Support\Str::uuid(),
            'company_id' => $company->id,
            'name' => 'Test Student',
            'email' => 'test@example.com',
            'phone' => '123456789',
        ]);

        StudentTeachingAgreement::create([
            'uuid' => \Illuminate\Support\Str::uuid(),
            'company_id' => $company->id,
            'student_id' => $student->id,
            'title' => 'Violin Beginner',
            'start_date' => Carbon::now()->subDays(10),
            'end_date' => Carbon::now()->addDays(30),
            'interval' => 'weekly',
            'weekday' => 1,
            'time' => '14:00',
            'duration' => 45,
        ]);

        $this->assertInstanceOf('Illuminate\Database\Eloquent\Collection', $student->teachingAgreements);
        $this->assertCount(1, $student->teachingAgreements);
        $this->assertInstanceOf(StudentTeachingAgreement::class, $student->teachingAgreements->first());
    }

    public function test_cannot_access_teaching_agreement_from_another_company(): void
    {
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();

        $company1 = \App\Models\Company::create([
            'user_id' => $user1->id,
            'name' => 'Company 1',
        ]);

        $company2 = \App\Models\Company::create([
            'user_id' => $user2->id,
            'name' => 'Company 2',
        ]);

        $student1 = Student::create([
            'uuid' => \Illuminate\Support\Str::uuid(),
            'company_id' => $company1->id,
            'name' => 'Student 1',
            'email' => 'student1@example.com',
            'phone' => '123456789',
        ]);

        $student2 = Student::create([
            'uuid' => \Illuminate\Support\Str::uuid(),
            'company_id' => $company2->id,
            'name' => 'Student 2',
            'email' => 'student2@example.com',
            'phone' => '987654321',
        ]);

        $agreement = StudentTeachingAgreement::create([
            'uuid' => \Illuminate\Support\Str::uuid(),
            'company_id' => $company2->id,
            'student_id' => $student2->id,
            'title' => 'Violin Beginner',
            'start_date' => Carbon::now()->subDays(10),
            'end_date' => Carbon::now()->addDays(30),
            'interval' => 'weekly',
            'weekday' => 1,
            'time' => '14:00',
            'duration' => 45,
        ]);

        $this->actingAs($user1);

        $response = $this->put(route('teaching-agreements.update', $agreement->id), [
            'title' => 'Unauthorized Update',
            'start_date' => Carbon::now()->format('Y-m-d'),
            'end_date' => Carbon::now()->addDays(30)->format('Y-m-d'),
            'interval' => 'weekly',
            'weekday' => 1,
            'time' => '14:00',
            'duration' => 45,
        ]);

        $response->assertStatus(403);
    }
}
