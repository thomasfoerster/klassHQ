<?php

namespace Tests\Feature;

use App\Models\Inventory;
use App\Models\Student;
use App\Models\StudentInventoryLending;
use App\Models\User;
use App\Models\Company;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class LendingTest extends TestCase
{
    use RefreshDatabase;

    public function test_inventory_and_student_pages_have_lending_modals(): void
    {
        $user = User::factory()->create();
        $company = Company::create([
            'user_id' => $user->id,
            'name' => 'Test Company',
        ]);
        $this->actingAs($user);

        $inventory = Inventory::create([
            'uuid' => Str::uuid(),
            'company_id' => $company->id,
            'name' => 'Test Inventory',
            'description' => 'Test Description',
        ]);

        $student = Student::create([
            'uuid' => Str::uuid(),
            'company_id' => $company->id,
            'name' => 'Test Student',
            'email' => 'test@example.com',
            'phone' => '123456789',
        ]);

        $inventoryResponse = $this->get(route('inventory.show', $inventory->uuid));
        $studentResponse = $this->get(route('students.show', $student->uuid));

        $inventoryResponse->assertStatus(200);
        $inventoryResponse->assertSee('add-lending-modal');
        $studentResponse->assertStatus(200);
        $studentResponse->assertSee('add-lending-modal');
    }

    public function test_lending_can_be_created(): void
    {
        $user = User::factory()->create();
        $company = Company::create([
            'user_id' => $user->id,
            'name' => 'Test Company',
        ]);
        $this->actingAs($user);

        $student = Student::create([
            'uuid' => Str::uuid(),
            'company_id' => $company->id,
            'name' => 'Test Student',
            'email' => 'test@example.com',
            'phone' => '123456789',
        ]);

        $inventory = Inventory::create([
            'uuid' => Str::uuid(),
            'company_id' => $company->id,
            'name' => 'Test Inventory',
            'description' => 'Test Description',
        ]);

        $response = $this->post(route('lendings.store'), [
            'uuid' => Str::uuid(),
            'company_id' => $company->id,
            'student_id' => $student->id,
            'inventory_id' => $inventory->id,
            'start_date' => now()->format('Y-m-d'),
            'end_date' => now()->addDays(30)->format('Y-m-d'),
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('student_inventory_lendings', [
            'company_id' => $company->id,
            'student_id' => $student->id,
            'inventory_id' => $inventory->id,
            'status' => 'active',
        ]);
    }

    public function test_lending_relationships(): void
    {
        $user = User::factory()->create();
        $company = Company::create([
            'user_id' => $user->id,
            'name' => 'Test Company',
        ]);

        $student = Student::create([
            'uuid' => Str::uuid(),
            'company_id' => $company->id,
            'name' => 'Test Student',
            'email' => 'test@example.com',
            'phone' => '123456789',
        ]);

        $inventory = Inventory::create([
            'uuid' => Str::uuid(),
            'company_id' => $company->id,
            'name' => 'Test Inventory',
            'description' => 'Test Description',
        ]);

        $lending = StudentInventoryLending::create([
            'uuid' => Str::uuid(),
            'company_id' => $company->id,
            'student_id' => $student->id,
            'inventory_id' => $inventory->id,
            'start_date' => now(),
            'end_date' => now()->addDays(30),
            'status' => 'active',
        ]);

        $this->assertInstanceOf(Student::class, $lending->student);
        $this->assertInstanceOf(Inventory::class, $lending->inventory);
        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Collection::class, $student->lendings);
        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Collection::class, $inventory->lendings);
    }
}
