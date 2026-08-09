<?php

namespace Tests\Feature;

use App\Filament\Resources\PublicationResource\Pages\CreatePublication;
use App\Models\Author;
use App\Models\Person;
use App\Models\Publication;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class PublicationAdminTest extends TestCase
{
    use RefreshDatabase;

    public function test_create_is_forbidden_until_a_person_exists(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get('/admin/publications/create')->assertForbidden();
    }

    public function test_admin_can_create_a_publication_with_ordered_authors_and_pdf(): void
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->create());
        $person = Person::factory()->create();

        $first = Author::create(['display_name' => 'First Author']);
        $second = Author::create(['display_name' => 'Second Author']);

        Livewire::test(CreatePublication::class)
            ->fillForm([
                'person_id' => $person->id,
                'publication_type' => 'journal_article',
                'title' => 'A Study of Testing',
                'status' => 'draft',
                'authors' => [
                    ['author_id' => $second->id, 'author_role' => null, 'is_corresponding' => false],
                    ['author_id' => $first->id, 'author_role' => 'Corresponding author', 'is_corresponding' => true],
                ],
                'pdf_path' => UploadedFile::fake()->create('paper.pdf', 200, 'application/pdf'),
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $publication = Publication::firstOrFail();

        $this->assertSame('a-study-of-testing', $publication->slug);
        $this->assertNotNull($publication->pdf);
        Storage::disk('public')->assertExists($publication->pdf->path);

        $orderedAuthorIds = $publication->authors()->pluck('authors.id')->all();
        $this->assertSame([$second->id, $first->id], $orderedAuthorIds);

        $corresponding = $publication->authors()->wherePivot('is_corresponding', true)->first();
        $this->assertSame($first->id, $corresponding->id);
    }
}
