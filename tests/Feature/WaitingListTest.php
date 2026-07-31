<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\CompanySettings;
use App\Models\User;
use App\Models\WaitingListEntry;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class WaitingListTest extends TestCase
{
    use RefreshDatabase;
    use WithFaker;

    /**
     * Test that the waiting list page displays correctly.
     */
    public function test_waiting_list_page_displays_correctly(): void
    {
        $user = User::factory()->create();
        $company = Company::factory()->create([
            'user_id' => $user->id,
        ]);

        $settings = CompanySettings::create([
            'company_id' => $company->id,
            'waitinglist_active' => true,
            'waitinglist_slug' => 'test-slug',
        ]);

        $response = $this
            ->actingAs($user)
            ->get(route('waiting-list'));

        $response->assertStatus(200);
        $response->assertSee('Waiting List URL');
        $response->assertSee('test-slug');
    }

    /**
     * Test that the public waiting list page displays correctly when active.
     */
    public function test_public_waiting_list_page_displays_when_active(): void
    {
        $user = User::factory()->create();
        $company = Company::factory()->create([
            'user_id' => $user->id,
            'name' => 'Test Company',
            'street' => 'Test Street',
            'city' => 'Test City',
        ]);

        $settings = CompanySettings::create([
            'company_id' => $company->id,
            'waitinglist_active' => true,
            'waitinglist_slug' => 'test-slug',
            'waitinglist_offerings' => ['Violin Beginner', 'Piano Advanced'],
        ]);

        $response = $this->get(route('waiting-list.public', ['slug' => 'test-slug']));

        $response->assertStatus(200);
        $response->assertSee('Test Company');
        $response->assertSee('Test Street');
        $response->assertSee('Test City');
        $response->assertSee('Join Our Waiting List');
        $response->assertSee('Violin Beginner');
        $response->assertSee('Piano Advanced');
    }

    /**
     * Test that the public waiting list page returns 404 when inactive.
     */
    public function test_public_waiting_list_page_returns_404_when_inactive(): void
    {
        $user = User::factory()->create();
        $company = Company::factory()->create([
            'user_id' => $user->id,
        ]);

        $settings = CompanySettings::create([
            'company_id' => $company->id,
            'waitinglist_active' => false,
            'waitinglist_slug' => 'test-slug',
        ]);

        $response = $this->get(route('waiting-list.public', ['slug' => 'test-slug']));

        $response->assertStatus(404);
    }

    /**
     * Test that a waiting list entry can be created.
     */
    public function test_waiting_list_entry_can_be_created(): void
    {
        $user = User::factory()->create();
        $company = Company::factory()->create([
            'user_id' => $user->id,
        ]);

        $settings = CompanySettings::create([
            'company_id' => $company->id,
            'waitinglist_active' => true,
            'waitinglist_slug' => 'test-slug',
            'waitinglist_offerings' => ['Violin Beginner', 'Piano Advanced'],
        ]);

        $response = $this->post(route('waiting-list.store', ['slug' => 'test-slug']), [
            'name' => 'Test Student',
            'email' => 'test@example.com',
            'phone' => '123456789',
            'street' => 'Test Street',
            'zipcode' => '12345',
            'city' => 'Test City',
            'country_code' => 'DE',
            'teaching_lesson' => 'Violin Beginner',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('status', 'waiting-list-entry-created');

        $this->assertDatabaseHas('waiting_list_entries', [
            'company_id' => $company->id,
            'name' => 'Test Student',
            'email' => 'test@example.com',
            'phone' => '123456789',
            'street' => 'Test Street',
            'zipcode' => '12345',
            'city' => 'Test City',
            'country_code' => 'DE',
            'teaching_lesson' => 'Violin Beginner',
        ]);
    }

    /**
     * Test that a waiting list entry is rejected when the lesson is not part of the offerings.
     */
    public function test_waiting_list_entry_rejected_when_lesson_not_offered(): void
    {
        $user = User::factory()->create();
        $company = Company::factory()->create([
            'user_id' => $user->id,
        ]);

        $settings = CompanySettings::create([
            'company_id' => $company->id,
            'waitinglist_active' => true,
            'waitinglist_slug' => 'test-slug',
            'waitinglist_offerings' => ['Violin Beginner', 'Piano Advanced'],
        ]);

        $response = $this->post(route('waiting-list.store', ['slug' => 'test-slug']), [
            'name' => 'Test Student',
            'email' => 'test@example.com',
            'teaching_lesson' => 'Drums Expert',
        ]);

        $response->assertSessionHasErrors('teaching_lesson');
        $this->assertDatabaseMissing('waiting_list_entries', [
            'company_id' => $company->id,
            'name' => 'Test Student',
        ]);
    }

    /**
     * Test that waiting list entries are displayed on the admin page.
     */
    public function test_waiting_list_are_displayed_on_admin_page(): void
    {
        $user = User::factory()->create();
        $company = Company::factory()->create([
            'user_id' => $user->id,
        ]);

        $settings = CompanySettings::create([
            'company_id' => $company->id,
            'waitinglist_active' => true,
            'waitinglist_slug' => 'test-slug',
        ]);

        $entry = WaitingListEntry::create([
            'company_id' => $company->id,
            'name' => 'Test Student',
            'email' => 'test@example.com',
            'phone' => '123456789',
            'teaching_lesson' => 'Violin Beginner',
        ]);

        $response = $this
            ->actingAs($user)
            ->get(route('waiting-list'));

        $response->assertStatus(200);
        $response->assertSee('Test Student');
        $response->assertSee('Violin Beginner');
        $response->assertSee('test@example.com');
    }
}
