<?php

namespace Tests\Feature;

use App\Models\Media;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MediaControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_media_is_served_with_a_cors_header(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('people/photo.png', 'fake image content');

        $media = Media::create([
            'disk' => 'public',
            'directory' => 'people',
            'file_name' => 'photo.png',
            'original_name' => 'photo.png',
            'mime_type' => 'image/png',
        ]);

        $response = $this->get($media->url);

        $response->assertOk();
        $response->assertHeader('Access-Control-Allow-Origin', '*');
    }

    public function test_media_url_uses_the_route_not_a_raw_storage_path(): void
    {
        $media = Media::create([
            'disk' => 'public',
            'directory' => 'people',
            'file_name' => 'photo.png',
            'original_name' => 'photo.png',
            'mime_type' => 'image/png',
        ]);

        $this->assertSame(route('media.show', $media), $media->url);
        $this->assertStringNotContainsString('/storage/', $media->url);
    }
}
