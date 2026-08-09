<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class NavigationTest extends TestCase
{
    use RefreshDatabase;

    #[DataProvider('publicPageRoutesProvider')]
    public function test_navigation_and_skip_link_are_present_on_every_public_page(string $uri): void
    {
        $response = $this->get($uri);

        $response->assertOk();
        $response->assertSee('Skip to main content');
        $response->assertSee('id="mobile-navigation"', false);
        $response->assertSee('aria-label="Primary"', false);
    }

    public static function publicPageRoutesProvider(): array
    {
        return [
            ['/'],
            ['/about'],
            ['/research'],
            ['/research/projects'],
            ['/publications'],
            ['/teaching'],
            ['/activities'],
            ['/news'],
            ['/cv'],
        ];
    }

    public function test_current_page_gets_aria_current_attribute(): void
    {
        $this->get('/about')->assertSee('aria-current="page"', false);
    }
}
