<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\Guardian;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GuardiansTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that a guardian can be added to a student.
     */
    public function test_guardian_can_be_added_to_student(): void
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
            ->post(route('guardians.store', $student->uuid), [
                'name' => 'Test Guardian',
                'email' => 'guardian@klasshq.com',
                'phone' => '123-456-7890',
                'street' => '123 Guardian St',
                'zipcode' => '12345',
                'city' => 'Guardian City',
                'countryCode' => 'DE',
            ]);

        $response->assertRedirect(route('students.show', $student->uuid));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('guardians', [
            'student_id' => $student->id,
            'company_id' => $company->id,
            'name' => 'Test Guardian',
            'email' => 'guardian@klasshq.com',
        ]);
    }

    /**
     * Test that guardian creation validation works.
     */
    public function test_guardian_creation_validation(): void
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
            ->post(route('guardians.store', $student->uuid), [
                'name' => '', // Empty name
                'email' => 'invalid-email', // Invalid email
            ]);

        $response->assertRedirect();
        $response->assertSessionHasErrors(['name', 'email']);
    }

    /**
     * Test that a guardian can be deleted.
     */
    public function test_guardian_can_be_deleted(): void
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
            ->delete(route('guardians.destroy', [
                'studentUuid' => $student->uuid,
                'guardianUuid' => $guardian->uuid,
            ]));

        $response->assertRedirect(route('students.show', $student->uuid));
        $response->assertSessionHas('success');

        $this->assertDatabaseMissing('guardians', [
            'id' => $guardian->id,
        ]);
    }

    /**
     * Test that a user cannot add a guardian to a student from another company.
     */
    public function test_user_cannot_add_guardian_to_student_from_another_company(): void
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
            ->post(route('guardians.store', $student->uuid), [
                'name' => 'Test Guardian',
                'email' => 'guardian@klasshq.com',
            ]);

        $response->assertStatus(404);
        
        $this->assertDatabaseMissing('guardians', [
            'student_id' => $student->id,
            'name' => 'Test Guardian',
        ]);
    }

    /**
     * Test that a user cannot delete a guardian from a student of another company.
     */
    public function test_user_cannot_delete_guardian_from_student_of_another_company(): void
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

        $guardian = Guardian::factory()->create([
            'student_id' => $student->id,
            'company_id' => $company2->id,
        ]);

        $response = $this
            ->actingAs($user1)
            ->delete(route('guardians.destroy', [
                'studentUuid' => $student->uuid,
                'guardianUuid' => $guardian->uuid,
            ]));

        $response->assertStatus(404);
        
        $this->assertDatabaseHas('guardians', [
            'id' => $guardian->id,
        ]);
    }

    /**
     * Test that a student can be deleted with all related data.
     */
    public function test_student_can_be_deleted_with_related_data(): void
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
            ->delete(route('students.destroy', $student->uuid));

        $response->assertRedirect(route('students'));
        $response->assertSessionHas('success');

        $this->assertDatabaseMissing('students', [
            'id' => $student->id,
        ]);
        
        $this->assertDatabaseMissing('guardians', [
            'id' => $guardian->id,
        ]);
    }

    /**
     * Test that a user cannot delete a student from another company.
     */
    public function test_user_cannot_delete_student_from_another_company(): void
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
            ->delete(route('students.destroy', $student->uuid));

        $response->assertStatus(404);
        
        $this->assertDatabaseHas('students', [
            'id' => $student->id,
        ]);
    }

    /**
     * Test that a guardian can be updated.
     */
    public function test_guardian_can_be_updated(): void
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
            'name' => 'Original Name',
            'email' => 'original@example.com',
            'phone' => '123-456-7890',
        ]);

        $response = $this
            ->actingAs($user)
            ->put(route('guardians.update', [
                'studentUuid' => $student->uuid,
                'guardianUuid' => $guardian->uuid,
            ]), [
                'name' => 'Updated Name',
                'email' => 'updated@example.com',
                'phone' => '987-654-3210',
                'street' => 'Updated Street',
                'zipcode' => '54321',
                'city' => 'Updated City',
                'countryCode' => 'US',
            ]);

        $response->assertRedirect(route('students.show', $student->uuid));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('guardians', [
            'id' => $guardian->id,
            'name' => 'Updated Name',
            'email' => 'updated@example.com',
            'phone' => '987-654-3210',
            'street' => 'Updated Street',
            'zipcode' => '54321',
            'city' => 'Updated City',
            'countryCode' => 'US',
        ]);
    }

    /**
     * Test that guardian update validation works.
     */
    public function test_guardian_update_validation(): void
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
            ->put(route('guardians.update', [
                'studentUuid' => $student->uuid,
                'guardianUuid' => $guardian->uuid,
            ]), [
                'name' => '', // Empty name
                'email' => 'invalid-email', // Invalid email
            ]);

        $response->assertRedirect();
        $response->assertSessionHasErrors(['name', 'email']);
    }

    /**
     * Test that a user cannot update a guardian from a student of another company.
     */
    public function test_user_cannot_update_guardian_from_student_of_another_company(): void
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

        $guardian = Guardian::factory()->create([
            'student_id' => $student->id,
            'company_id' => $company2->id,
            'name' => 'Original Name',
        ]);

        $response = $this
            ->actingAs($user1)
            ->put(route('guardians.update', [
                'studentUuid' => $student->uuid,
                'guardianUuid' => $guardian->uuid,
            ]), [
                'name' => 'Unauthorized Update',
                'email' => 'unauthorized@example.com',
            ]);

        $response->assertStatus(404);
        
        $this->assertDatabaseHas('guardians', [
            'id' => $guardian->id,
            'name' => 'Original Name',
        ]);
    }
}
