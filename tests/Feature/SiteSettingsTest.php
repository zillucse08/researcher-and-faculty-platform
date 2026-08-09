<?php

namespace Tests\Feature;

use App\Filament\Pages\ManageSiteSettings;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class SiteSettingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_and_admins_can_view_the_page(): void
    {
        $this->get('/admin/manage-site-settings')->assertRedirect('/admin/login');

        $this->actingAs(User::factory()->create());
        $this->get('/admin/manage-site-settings')->assertOk();
    }

    public function test_admin_can_save_site_settings(): void
    {
        $this->actingAs(User::factory()->create());

        Livewire::test(ManageSiteSettings::class)
            ->fillForm([
                'site_title' => 'Custom Site Title',
                'footer_text' => 'Custom footer note.',
                'default_meta_title' => 'Default Title',
                'default_meta_description' => 'Default description.',
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertSame('Custom Site Title', SiteSetting::get('site_title'));
        $this->assertSame('Custom footer note.', SiteSetting::get('footer_text'));
    }

    public function test_custom_site_title_appears_on_public_pages(): void
    {
        SiteSetting::set('site_title', 'My Custom Academic Site');

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('My Custom Academic Site');
    }

    public function test_footer_text_appears_on_public_pages(): void
    {
        SiteSetting::set('footer_text', 'A custom footer message.');

        $this->get('/')->assertSee('A custom footer message.');
    }

    public function test_default_meta_description_is_used_when_page_has_none(): void
    {
        SiteSetting::set('default_meta_description', 'Site-wide fallback description.');

        $response = $this->get('/teaching');

        $response->assertOk();
        $response->assertSee('Site-wide fallback description.', false);
    }
}
