<?php

namespace Tests\Feature;

use App\Filament\Pages\ManageProfile;
use App\Filament\Resources\NewsPostResource;
use App\Filament\Resources\PublicationResource;
use App\Models\Person;
use App\Models\User;
use Filament\Forms\Components\Component;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class FileUploadPreviewConfigTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Filament's FileUpload fetches already-uploaded files in explicit CORS
     * mode to display their size/thumbnail, which the browser blocks even
     * for same-origin files unless the server sends an
     * Access-Control-Allow-Origin header (see deploy/nginx.conf.example).
     * Since we independently track file metadata via the Media model, we
     * don't need Filament's own re-verification -- fetchFileInformation(false)
     * avoids the browser request (and the CORS error) entirely. This test
     * guards against that setting being silently removed later.
     */
    public function test_photo_and_cv_uploads_do_not_fetch_file_information(): void
    {
        $this->actingAs(User::factory()->create());
        Person::factory()->create();

        $component = Livewire::test(ManageProfile::class);
        $form = $component->instance()->form;

        $this->assertFalse($this->findField($form, 'profile_photo_path')->shouldFetchFileInformation());
        $this->assertFalse($this->findField($form, 'cv_path')->shouldFetchFileInformation());
    }

    public function test_publication_pdf_upload_does_not_fetch_file_information(): void
    {
        $this->actingAs(User::factory()->create());
        Person::factory()->create();

        $component = Livewire::test(PublicationResource\Pages\CreatePublication::class);
        $form = $component->instance()->form;

        $this->assertFalse($this->findField($form, 'pdf_path')->shouldFetchFileInformation());
    }

    public function test_news_featured_image_upload_does_not_fetch_file_information(): void
    {
        $this->actingAs(User::factory()->create());
        Person::factory()->create();

        $component = Livewire::test(NewsPostResource\Pages\CreateNewsPost::class);
        $form = $component->instance()->form;

        $this->assertFalse($this->findField($form, 'featured_image_path')->shouldFetchFileInformation());
    }

    private function findField(mixed $form, string $name): Component
    {
        return collect($form->getFlatComponents(withHidden: true))
            ->first(fn (Component $component): bool => method_exists($component, 'getName') && $component->getName() === $name);
    }
}
