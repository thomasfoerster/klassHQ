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
     * Test that a company can update its waitinglist settings.
     */
    public function test_company_can_update_waitinglist_settings(): void
    {
        $user = User::factory()->create();
        $company = Company::factory()->create([
            'user_id' => $user->id,
        ]);

        $settings = CompanySettings::create([
            'company_id' => $company->id,
            'waitinglist_active' => false,
            'waitinglist_slug' => 'test-slug-' . uniqid(),
        ]);

        $response = $this
            ->actingAs($user)
            ->patch(route('company.settings.update.waitinglist'), [
                'waitinglist_active' => true,
                'waitinglist_slug' => 'new-test-slug',
                'waitinglist_offerings' => "Violin Beginner\nPiano Advanced\n\nViolin Beginner",
            ]);

        $response->assertRedirect(route('company.settings'));
        $this->assertDatabaseHas('company_settings', [
            'company_id' => $company->id,
            'waitinglist_active' => true,
            'waitinglist_slug' => 'new-test-slug',
        ]);
        $this->assertEquals(['Violin Beginner', 'Piano Advanced'], $settings->fresh()->waitinglist_offerings);
    }

    /**
     * Test that waitinglist offerings are required.
     */
    public function test_waitinglist_offerings_are_required(): void
    {
        $user = User::factory()->create();
        $company = Company::factory()->create([
            'user_id' => $user->id,
        ]);

        $settings = CompanySettings::create([
            'company_id' => $company->id,
            'waitinglist_active' => false,
            'waitinglist_slug' => 'test-slug-' . uniqid(),
        ]);

        $response = $this
            ->actingAs($user)
            ->patch(route('company.settings.update.waitinglist'), [
                'waitinglist_active' => true,
                'waitinglist_slug' => 'new-test-slug',
                'waitinglist_offerings' => '',
            ]);

        $response->assertSessionHasErrors('waitinglist_offerings');
    }

    /**
     * Test that waitinglist slug must be unique.
     */
    public function test_waitinglist_slug_must_be_unique(): void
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
            'waitinglist_active' => true,
            'waitinglist_slug' => 'unique-slug',
        ]);

        $response = $this
            ->actingAs($user2)
            ->patch(route('company.settings.update.waitinglist'), [
                'waitinglist_active' => true,
                'waitinglist_slug' => 'unique-slug', // Same as company1
                'waitinglist_offerings' => 'Violin Beginner',
            ]);

        $response->assertSessionHasErrors('waitinglist_slug');

        $response = $this
            ->actingAs($user2)
            ->patch(route('company.settings.update.waitinglist'), [
                'waitinglist_active' => true,
                'waitinglist_slug' => 'different-slug',
                'waitinglist_offerings' => 'Violin Beginner',
            ]);

        $response->assertRedirect(route('company.settings'));
        $this->assertDatabaseHas('company_settings', [
            'company_id' => $company2->id,
            'waitinglist_slug' => 'different-slug',
        ]);
    }
}
