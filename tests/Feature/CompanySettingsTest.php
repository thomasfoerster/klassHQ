<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\CompanySettings;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class CompanySettingsTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that a company can update its wishlist settings.
     */
    public function test_company_can_update_wishlist_settings(): void
    {
        $user = User::factory()->create();
        $company = Company::factory()->create([
            'user_id' => $user->id,
        ]);

        $settings = CompanySettings::create([
            'company_id' => $company->id,
            'wishlist_active' => false,
            'wishlist_slug' => 'test-slug-' . uniqid(),
        ]);

        $response = $this
            ->actingAs($user)
            ->patch(route('company.settings.update'), [
                'name' => $company->name,
                'wishlist_active' => true,
                'wishlist_slug' => 'new-test-slug',
            ]);

        $response->assertRedirect(route('company.settings'));
        $this->assertDatabaseHas('company_settings', [
            'company_id' => $company->id,
            'wishlist_active' => true,
            'wishlist_slug' => 'new-test-slug',
        ]);
    }

    /**
     * Test that wishlist slug must be unique.
     */
    public function test_wishlist_slug_must_be_unique(): void
    {
        $user1 = User::factory()->create();
        $company1 = Company::factory()->create([
            'user_id' => $user1->id,
        ]);

        $user2 = User::factory()->create();
        $company2 = Company::factory()->create([
            'user_id' => $user2->id,
        ]);

        $settings1 = CompanySettings::create([
            'company_id' => $company1->id,
            'wishlist_active' => true,
            'wishlist_slug' => 'unique-slug',
        ]);

        $response = $this
            ->actingAs($user2)
            ->patch(route('company.settings.update'), [
                'name' => $company2->name,
                'wishlist_active' => true,
                'wishlist_slug' => 'unique-slug', // Same as company1
            ]);

        $response->assertSessionHasErrors('wishlist_slug');
        
        $response = $this
            ->actingAs($user2)
            ->patch(route('company.settings.update'), [
                'name' => $company2->name,
                'wishlist_active' => true,
                'wishlist_slug' => 'different-slug',
            ]);

        $response->assertRedirect(route('company.settings'));
        $this->assertDatabaseHas('company_settings', [
            'company_id' => $company2->id,
            'wishlist_slug' => 'different-slug',
        ]);
    }
}
