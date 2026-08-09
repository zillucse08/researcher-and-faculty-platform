<?php

namespace Tests\Feature;

use App\Filament\Widgets\ContentOverview;
use App\Models\Award;
use App\Models\Person;
use App\Models\Publication;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_loads_with_content_overview_widget(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get('/admin')
            ->assertOk()
            ->assertSeeLivewire(ContentOverview::class);
    }

    public function test_content_overview_shows_zero_counts_without_a_person(): void
    {
        $this->actingAs(User::factory()->create());

        Livewire::test(ContentOverview::class)
            ->assertSee('Publications')
            ->assertSee('0');
    }

    public function test_content_overview_reflects_real_counts(): void
    {
        $this->actingAs(User::factory()->create());
        $person = Person::factory()->create();
        Publication::factory()->for($person)->count(3)->create();
        Award::factory()->for($person)->count(2)->create();

        $response = Livewire::test(ContentOverview::class);

        $response->assertSee('3');
        $response->assertSee('2');
    }

    public function test_login_page_shows_the_custom_logo(): void
    {
        $this->get('/admin/login')
            ->assertOk()
            ->assertSee('assets/img/logo.png', false);
    }
}
