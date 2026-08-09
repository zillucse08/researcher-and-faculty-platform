<?php

namespace Tests\Feature;

use App\Models\Person;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get('/admin/manage-profile')->assertRedirect('/admin/login');
    }

    public function test_admin_can_view_login_page(): void
    {
        $this->get('/admin/login')->assertOk();
    }

    public function test_authenticated_admin_can_view_profile_page(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get('/admin/manage-profile')->assertOk();
    }

    #[DataProvider('resourceIndexRoutesProvider')]
    public function test_authenticated_admin_can_view_resource_index(string $route): void
    {
        $this->actingAs(User::factory()->create());

        $this->get($route)->assertOk();
    }

    public static function resourceIndexRoutesProvider(): array
    {
        return [
            ['/admin/academic-affiliations'],
            ['/admin/education'],
            ['/admin/experiences'],
            ['/admin/external-profiles'],
            ['/admin/research-interests'],
        ];
    }

    public function test_child_resource_create_is_blocked_until_a_person_exists(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get('/admin/education/create')->assertForbidden();
    }

    public function test_child_resource_create_is_allowed_once_a_person_exists(): void
    {
        $this->actingAs(User::factory()->create());
        Person::factory()->create();

        $this->get('/admin/education/create')->assertOk();
    }

    public function test_guest_can_view_password_reset_request_page(): void
    {
        $this->get('/admin/password-reset/request')->assertOk();
    }

    public function test_authenticated_admin_can_view_their_own_account_profile_page(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get('/admin/profile')->assertOk();
    }
}
