<?php

namespace Tests\Feature;

use App\Models\Person;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HeaderFooterTest extends TestCase
{
    use RefreshDatabase;

    public function test_header_shows_a_distinct_contact_action(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee(route('contact'), false);
    }

    public function test_footer_shows_quick_links_and_logo(): void
    {
        Person::factory()->create(['email' => 'owner@example.test']);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Quick Links');
        $response->assertSee('owner@example.test');
        $response->assertSee('assets/img/logo.png', false);
    }
}
