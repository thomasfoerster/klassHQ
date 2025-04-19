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
}
