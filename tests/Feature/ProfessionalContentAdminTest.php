<?php

namespace Tests\Feature;

use App\Models\Media;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class ProfessionalContentAdminTest extends TestCase
{
    use RefreshDatabase;

    #[DataProvider('resourceIndexRoutesProvider')]
    public function test_authenticated_admin_can_view_resource_index(string $route): void
    {
        $this->actingAs(User::factory()->create());

        $this->get($route)->assertOk();
    }

    public static function resourceIndexRoutesProvider(): array
    {
        return [
            ['/admin/awards'],
            ['/admin/professional-activities'],
            ['/admin/news-posts'],
            ['/admin/media'],
        ];
    }

    #[DataProvider('createBlockedRoutesProvider')]
    public function test_create_is_blocked_until_a_person_exists(string $route): void
    {
        $this->actingAs(User::factory()->create());

        $this->get($route)->assertForbidden();
    }

    public static function createBlockedRoutesProvider(): array
    {
        return [
            ['/admin/awards/create'],
            ['/admin/professional-activities/create'],
            ['/admin/news-posts/create'],
        ];
    }

    public function test_media_resource_has_no_create_route(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get('/admin/media/create')->assertNotFound();
    }

    public function test_media_resource_can_edit_metadata(): void
    {
        $this->actingAs(User::factory()->create());
        $media = Media::create([
            'disk' => 'public',
            'file_name' => 'photo.jpg',
            'original_name' => 'photo.jpg',
            'mime_type' => 'image/jpeg',
        ]);

        $this->get("/admin/media/{$media->id}/edit")->assertOk();
    }
}
