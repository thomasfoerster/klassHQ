<?php

namespace Tests\Feature;

use App\Models\Inventory;
use App\Models\User;
use App\Models\Company;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class InventoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_inventory_index_page_can_be_rendered(): void
    {
        $user = User::factory()->create();
        $company = Company::create([
            'user_id' => $user->id,
            'name' => 'Test Company',
        ]);
        $this->actingAs($user);

        $response = $this->get(route('inventory.index'));

        $response->assertStatus(200);
    }

    public function test_inventory_show_page_can_be_rendered(): void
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

        $response = $this->get(route('inventory.show', $inventory->uuid));

        $response->assertStatus(200);
        $response->assertSee('Test Inventory');
        $response->assertSee('Test Description');
    }

    public function test_inventory_has_company_relationship(): void
    {
        $user = User::factory()->create();
        $company = Company::create([
            'user_id' => $user->id,
            'name' => 'Test Company',
        ]);

        $inventory = Inventory::create([
            'uuid' => Str::uuid(),
            'company_id' => $company->id,
            'name' => 'Test Inventory',
            'description' => 'Test Description',
        ]);

        $this->assertInstanceOf(Company::class, $inventory->company);
    }

    public function test_inventory_can_be_created(): void
    {
        $user = User::factory()->create();
        $company = Company::create([
            'user_id' => $user->id,
            'name' => 'Test Company',
        ]);
        $this->actingAs($user);

        $response = $this->post(route('inventory.store'), [
            'name' => 'New Inventory Item',
            'description' => 'New Description',
        ]);

        $response->assertRedirect(route('inventory.index'));
        $response->assertSessionHas('success', 'Inventory item created successfully.');

        $this->assertDatabaseHas('inventories', [
            'company_id' => $company->id,
            'name' => 'New Inventory Item',
            'description' => 'New Description',
        ]);
    }

    public function test_inventory_requires_name(): void
    {
        $user = User::factory()->create();
        $company = Company::create([
            'user_id' => $user->id,
            'name' => 'Test Company',
        ]);
        $this->actingAs($user);

        $response = $this->post(route('inventory.store'), [
            'description' => 'New Description',
        ]);

        $response->assertSessionHasErrors('name');
        $this->assertDatabaseMissing('inventories', [
            'description' => 'New Description',
        ]);
    }

    public function test_inventory_can_be_updated(): void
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
            'name' => 'Original Name',
            'description' => 'Original Description',
        ]);

        $response = $this->put(route('inventory.update', $inventory->uuid), [
            'name' => 'Updated Name',
            'description' => 'Updated Description',
        ]);

        $response->assertRedirect(route('inventory.show', $inventory->uuid));
        $response->assertSessionHas('success', 'Inventory item updated successfully.');

        $this->assertDatabaseHas('inventories', [
            'id' => $inventory->id,
            'name' => 'Updated Name',
            'description' => 'Updated Description',
        ]);
    }

    public function test_inventory_update_requires_name(): void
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
            'name' => 'Original Name',
            'description' => 'Original Description',
        ]);

        $response = $this->put(route('inventory.update', $inventory->uuid), [
            'name' => '',
            'description' => 'Updated Description',
        ]);

        $response->assertSessionHasErrors('name');
        $this->assertDatabaseHas('inventories', [
            'id' => $inventory->id,
            'name' => 'Original Name',
            'description' => 'Original Description',
        ]);
    }

    public function test_user_cannot_update_inventory_from_another_company(): void
    {
        $user1 = User::factory()->create();
        $company1 = Company::create([
            'user_id' => $user1->id,
            'name' => 'Company 1',
        ]);

        $user2 = User::factory()->create();
        $company2 = Company::create([
            'user_id' => $user2->id,
            'name' => 'Company 2',
        ]);

        $inventory = Inventory::create([
            'uuid' => Str::uuid(),
            'company_id' => $company2->id,
            'name' => 'Original Name',
            'description' => 'Original Description',
        ]);

        $this->actingAs($user1);

        $response = $this->put(route('inventory.update', $inventory->uuid), [
            'name' => 'Updated Name',
            'description' => 'Updated Description',
        ]);

        $response->assertStatus(404);
        $this->assertDatabaseHas('inventories', [
            'id' => $inventory->id,
            'name' => 'Original Name',
            'description' => 'Original Description',
        ]);
    }

    public function test_inventory_can_be_deleted(): void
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

        $response = $this->delete(route('inventory.destroy', $inventory->uuid));

        $response->assertRedirect(route('inventory.index'));
        $response->assertSessionHas('success', 'Inventory item deleted successfully.');

        $this->assertDatabaseMissing('inventories', [
            'id' => $inventory->id,
        ]);
    }

    public function test_associated_lendings_are_deleted_when_inventory_is_deleted(): void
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

        $student = \App\Models\Student::create([
            'uuid' => Str::uuid(),
            'company_id' => $company->id,
            'name' => 'Test Student',
            'email' => 'test@example.com',
        ]);

        $lending = \App\Models\StudentInventoryLending::create([
            'uuid' => Str::uuid(),
            'company_id' => $company->id,
            'student_id' => $student->id,
            'inventory_id' => $inventory->id,
            'start_date' => now(),
            'end_date' => now()->addDays(30),
            'status' => 'active',
        ]);

        $this->assertDatabaseHas('student_inventory_lendings', [
            'id' => $lending->id,
        ]);

        $response = $this->delete(route('inventory.destroy', $inventory->uuid));

        $response->assertRedirect(route('inventory.index'));

        $this->assertDatabaseMissing('inventories', [
            'id' => $inventory->id,
        ]);

        $this->assertDatabaseMissing('student_inventory_lendings', [
            'id' => $lending->id,
        ]);
    }

    public function test_user_cannot_delete_inventory_from_another_company(): void
    {
        $user1 = User::factory()->create();
        $company1 = Company::create([
            'user_id' => $user1->id,
            'name' => 'Company 1',
        ]);

        $user2 = User::factory()->create();
        $company2 = Company::create([
            'user_id' => $user2->id,
            'name' => 'Company 2',
        ]);

        $inventory = Inventory::create([
            'uuid' => Str::uuid(),
            'company_id' => $company2->id,
            'name' => 'Test Inventory',
            'description' => 'Test Description',
        ]);

        $this->actingAs($user1);

        $response = $this->delete(route('inventory.destroy', $inventory->uuid));

        $response->assertStatus(404);

        $this->assertDatabaseHas('inventories', [
            'id' => $inventory->id,
            'name' => 'Test Inventory',
        ]);
    }
}
