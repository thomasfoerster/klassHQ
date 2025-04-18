<?php

namespace Tests\Feature;

use Tests\TestCase;

class MenuItemsTest extends TestCase
{


    /**
     * Test that menu items are not accessible when not authenticated.
     */
    public function test_menu_items_are_not_accessible_when_not_authenticated(): void
    {
        $response = $this->get('/dashboard');
        $response->assertRedirect('/login');

        $response = $this->get('/timetable');
        $response->assertRedirect('/login');

        $response = $this->get('/students');
        $response->assertRedirect('/login');

        $response = $this->get('/waiting-list');
        $response->assertRedirect('/login');

        $response = $this->get('/inventory');
        $response->assertRedirect('/login');
    }
}
