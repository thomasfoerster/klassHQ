<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\Student;
use App\Models\User;
use App\Models\Guardian;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentsTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that the students list page can be rendered.
     */
    public function test_students_list_page_can_be_rendered(): void
    {
        $user = User::factory()->create();
        $company = Company::factory()->create([
            'user_id' => $user->id,
        ]);

        Student::factory()->count(3)->create([
            'company_id' => $company->id,
        ]);

        $response = $this
            ->actingAs($user)
            ->get(route('students'));

        $response->assertStatus(200);
        $response->assertViewIs('students.index');
        $response->assertViewHas('students');
    }

    /**
     * Test that the students list page shows only students for the authenticated user's company.
     */
    public function test_students_list_shows_only_company_students(): void
    {
        $user1 = User::factory()->create();
        $company1 = Company::factory()->create([
            'user_id' => $user1->id,
        ]);

        $user2 = User::factory()->create();
        $company2 = Company::factory()->create([
            'user_id' => $user2->id,
        ]);

        $student1 = Student::factory()->create([
            'company_id' => $company1->id,
            'name' => 'Student for Company 1',
        ]);

        $student2 = Student::factory()->create([
            'company_id' => $company2->id,
            'name' => 'Student for Company 2',
        ]);

        $response = $this
            ->actingAs($user1)
            ->get(route('students'));

        $response->assertStatus(200);
        $response->assertSee($student1->name);
        $response->assertDontSee($student2->name);

        $response = $this
            ->actingAs($user2)
            ->get(route('students'));

        $response->assertStatus(200);
        $response->assertSee($student2->name);
        $response->assertDontSee($student1->name);
    }

    /**
     * Test that the student detail page can be rendered.
     */
    public function test_student_detail_page_can_be_rendered(): void
    {
        $user = User::factory()->create();
        $company = Company::factory()->create([
            'user_id' => $user->id,
        ]);

        $student = Student::factory()->create([
            'company_id' => $company->id,
        ]);

        $guardian = Guardian::factory()->create([
            'student_id' => $student->id,
            'company_id' => $company->id,
        ]);

        $response = $this
            ->actingAs($user)
            ->get(route('students.show', $student->uuid));

        $response->assertStatus(200);
        $response->assertViewIs('students.show');
        $response->assertViewHas('student');
        $response->assertViewHas('guardians');
        $response->assertViewHas('attendanceRecords');
        $response->assertSee($student->name);
    }

    /**
     * Test that a user cannot view a student from another company.
     */
    public function test_user_cannot_view_student_from_another_company(): void
    {
        $user1 = User::factory()->create();
        $company1 = Company::factory()->create([
            'user_id' => $user1->id,
        ]);

        $user2 = User::factory()->create();
        $company2 = Company::factory()->create([
            'user_id' => $user2->id,
        ]);

        $student = Student::factory()->create([
            'company_id' => $company2->id,
        ]);

        $response = $this
            ->actingAs($user1)
            ->get(route('students.show', $student->uuid));

        $response->assertStatus(404);
    }

    /**
     * Test that attendance records can be added to a student.
     */
    public function test_attendance_record_can_be_added(): void
    {
        $user = User::factory()->create();
        $company = Company::factory()->create([
            'user_id' => $user->id,
        ]);

        $student = Student::factory()->create([
            'company_id' => $company->id,
        ]);

        $response = $this
            ->actingAs($user)
            ->post(route('students.attendance.store', $student->uuid), [
                'date' => '2025-04-19',
                'hour' => 14,
                'minute' => 30,
                'status' => 'attended',
                'notes' => 'Test attendance record',
            ]);

        $response->assertRedirect(route('students.show', $student->uuid));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('student_attendances', [
            'student_id' => $student->id,
            'date' => '2025-04-19',
            'status' => 'attended',
            'notes' => 'Test attendance record',
        ]);
    }

    /**
     * Test that attendance record validation works.
     */
    public function test_attendance_record_validation(): void
    {
        $user = User::factory()->create();
        $company = Company::factory()->create([
            'user_id' => $user->id,
        ]);

        $student = Student::factory()->create([
            'company_id' => $company->id,
        ]);

        $response = $this
            ->actingAs($user)
            ->post(route('students.attendance.store', $student->uuid), [
                'date' => '',
                'hour' => '',
                'minute' => '',
                'status' => '',
            ]);

        $response->assertRedirect();
        $response->assertSessionHasErrors(['date', 'hour', 'minute', 'status']);

        $response = $this
            ->actingAs($user)
            ->post(route('students.attendance.store', $student->uuid), [
                'date' => '2025-04-19',
                'hour' => 14,
                'minute' => 30,
                'status' => 'invalid-status',
            ]);

        $response->assertRedirect();
        $response->assertSessionHasErrors('status');
    }

    /**
     * Test that a user cannot add attendance records to a student from another company.
     */
    public function test_user_cannot_add_attendance_to_student_from_another_company(): void
    {
        $user1 = User::factory()->create();
        $company1 = Company::factory()->create([
            'user_id' => $user1->id,
        ]);

        $user2 = User::factory()->create();
        $company2 = Company::factory()->create([
            'user_id' => $user2->id,
        ]);

        $student = Student::factory()->create([
            'company_id' => $company2->id,
        ]);

        $response = $this
            ->actingAs($user1)
            ->post(route('students.attendance.store', $student->uuid), [
                'date' => '2025-04-19',
                'hour' => 14,
                'minute' => 30,
                'status' => 'attended',
                'notes' => 'Test attendance record',
            ]);

        $response->assertStatus(404);
        
        $this->assertDatabaseMissing('student_attendances', [
            'student_id' => $student->id,
        ]);
    }
}
