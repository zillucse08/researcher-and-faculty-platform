<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminBrandingTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_uses_a_4rem_logo(): void
    {
        $this->get('/admin/login')
            ->assertOk()
            ->assertSee('height: 4rem', false);
    }

    public function test_panel_pages_use_a_3rem_logo(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get('/admin')
            ->assertOk()
            ->assertSee('height: 3rem', false);
    }

    public function test_favicon_is_present_on_admin_and_public_pages(): void
    {
        $this->get('/admin/login')->assertSee('assets/img/favicon.png', false);
        $this->get('/')->assertSee('assets/img/favicon.png', false);
        $this->get('/this-route-does-not-exist')->assertSee('assets/img/favicon.png', false);
    }
}
