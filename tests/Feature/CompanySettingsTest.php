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
     * Test that a company can update its information.
     */
    public function test_company_can_update_information(): void
    {
        $user = User::factory()->create();
        $company = Company::factory()->create([
            'user_id' => $user->id,
            'name' => 'Old Company Name',
            'street' => 'Old Street',
            'city' => 'Old City',
            'zipcode' => '12345',
            'country_code' => 'DE',
            'vat_id' => 'DE123456789',
        ]);

        $response = $this
            ->actingAs($user)
            ->patch(route('company.settings.update.company'), [
                'name' => 'New Company Name',
                'street' => 'New Street',
                'city' => 'New City',
                'zipcode' => '54321',
                'country_code' => 'US',
                'vat_id' => 'US987654321',
            ]);

        $response->assertRedirect(route('company.settings'));
        $this->assertDatabaseHas('companies', [
            'id' => $company->id,
            'name' => 'New Company Name',
            'street' => 'New Street',
            'city' => 'New City',
            'zipcode' => '54321',
            'country_code' => 'US',
            'vat_id' => 'US987654321',
        ]);
    }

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
            ->patch(route('company.settings.update.wishlist'), [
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
            ->patch(route('company.settings.update.wishlist'), [
                'wishlist_active' => true,
                'wishlist_slug' => 'unique-slug', // Same as company1
            ]);

        $response->assertSessionHasErrors('wishlist_slug');
        
        $response = $this
            ->actingAs($user2)
            ->patch(route('company.settings.update.wishlist'), [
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
