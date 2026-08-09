<?php

namespace Tests\Feature;

use App\Filament\Pages\ManageProfile;
use App\Filament\Resources\NewsPostResource;
use App\Filament\Resources\PublicationResource;
use App\Models\Media;
use App\Models\NewsPost;
use App\Models\Person;
use App\Models\Publication;
use App\Models\User;
use Filament\Forms\Components\BaseFileUpload;
use Filament\Forms\Components\Component;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class FileUploadPreviewConfigTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
    }

    /**
     * Filament's FileUpload builds an already-uploaded file's preview URL
     * as Storage::disk($disk)->url($path) internally, regardless of our
     * own Media table -- it fetches that URL in explicit CORS mode, which
     * the browser blocks even for same-origin URLs unless the server sends
     * an Access-Control-Allow-Origin header. Neither `php artisan serve`'s
     * static file shortcut nor a typical Nginx `try_files` block ever
     * routes a real static file through PHP, so no header can be attached
     * to it there. FilamentMediaResolver overrides the URL generation to
     * route through MediaController instead, which always reaches
     * Laravel and can attach that header. These tests guard against the
     * override being silently removed.
     */
    public function test_existing_profile_photo_resolves_through_the_media_route(): void
    {
        $this->actingAs(User::factory()->create());
        $media = $this->createMedia('people', 'photo.png');
        Person::factory()->create(['profile_photo_media_id' => $media->id]);

        $url = $this->resolvedUrlFor(Livewire::test(ManageProfile::class), 'profile_photo_path');

        $this->assertStringContainsString("/media/{$media->id}", $url);
        $this->assertStringNotContainsString('/storage/', $url);
    }

    public function test_existing_publication_pdf_resolves_through_the_media_route(): void
    {
        $this->actingAs(User::factory()->create());
        $person = Person::factory()->create();
        $media = $this->createMedia('publications', 'paper.pdf', 'application/pdf');
        $publication = Publication::factory()->for($person)->create(['pdf_media_id' => $media->id]);

        $url = $this->resolvedUrlFor(
            Livewire::test(PublicationResource\Pages\EditPublication::class, ['record' => $publication->getKey()]),
            'pdf_path',
        );

        $this->assertStringContainsString("/media/{$media->id}", $url);
        $this->assertStringNotContainsString('/storage/', $url);
    }

    public function test_existing_news_featured_image_resolves_through_the_media_route(): void
    {
        $this->actingAs(User::factory()->create());
        $person = Person::factory()->create();
        $media = $this->createMedia('news', 'story.png');
        $post = NewsPost::factory()->for($person)->create(['featured_image_media_id' => $media->id]);

        $url = $this->resolvedUrlFor(
            Livewire::test(NewsPostResource\Pages\EditNewsPost::class, ['record' => $post->getKey()]),
            'featured_image_path',
        );

        $this->assertStringContainsString("/media/{$media->id}", $url);
        $this->assertStringNotContainsString('/storage/', $url);
    }

    private function createMedia(string $directory, string $fileName, string $mimeType = 'image/png'): Media
    {
        // The physical file must actually exist on the fake disk -- Filament's
        // FileUpload silently drops a field's state during hydration if the
        // referenced file doesn't exist, before our resolver ever runs.
        Storage::disk('public')->put("{$directory}/{$fileName}", 'fake file content');

        return Media::create([
            'disk' => 'public',
            'directory' => $directory,
            'file_name' => $fileName,
            'original_name' => $fileName,
            'mime_type' => $mimeType,
        ]);
    }

    private function resolvedUrlFor(mixed $component, string $fieldName): ?string
    {
        $field = collect($component->instance()->form->getFlatComponents(withHidden: true))
            ->first(fn (Component $c): bool => $c instanceof BaseFileUpload && $c->getName() === $fieldName);

        $files = $field->getUploadedFiles();

        return array_values($files ?? [])[0]['url'] ?? null;
    }
}
