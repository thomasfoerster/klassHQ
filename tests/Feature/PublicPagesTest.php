<?php

namespace Tests\Feature;

use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    /**
     * Test that all public pages are accessible.
     */
    public function test_public_pages_are_accessible(): void
    {
        foreach (['/', '/roadmap', '/imprint', '/privacy', '/terms'] as $uri) {
            $this->get($uri)->assertStatus(200);
        }
    }

    /**
     * The language switcher dropdown requires Alpine.js, which is bundled with the
     * Livewire assets. Livewire only auto-injects them when a Livewire component
     * renders on the page, so pages with the switcher but without a component must
     * include them manually (see welcome.blade.php). This guards against the menu
     * silently breaking again.
     *
     * Note: one request per test method – Livewire's asset state is not reset
     * between requests within the same test.
     */
    public function test_welcome_page_includes_language_switcher_and_livewire_assets(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('/language/de', false);
        $response->assertSee('/livewire/livewire', false);
    }

    public function test_roadmap_page_includes_language_switcher_and_livewire_assets(): void
    {
        $response = $this->get('/roadmap');

        $response->assertStatus(200);
        $response->assertSee('/language/de', false);
        $response->assertSee('/livewire/livewire', false);
    }
}
