<?php

namespace Tests\Feature;

use App\Enums\ContentStatus;
use App\Enums\PublicationType;
use App\Models\Person;
use App\Models\Publication;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicationPublicTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_shows_only_published_publications_for_the_owner(): void
    {
        $person = Person::factory()->create();
        $otherPerson = Person::factory()->create();

        $published = Publication::factory()->for($person)->create([
            'title' => 'Visible Published Paper',
            'status' => ContentStatus::Published,
        ]);
        Publication::factory()->for($person)->create([
            'title' => 'Hidden Draft Paper',
            'status' => ContentStatus::Draft,
        ]);
        Publication::factory()->for($otherPerson)->create([
            'title' => 'Other Person Paper',
            'status' => ContentStatus::Published,
        ]);

        $response = $this->get('/publications');

        $response->assertOk();
        $response->assertSee('Visible Published Paper');
        $response->assertDontSee('Hidden Draft Paper');
        $response->assertDontSee('Other Person Paper');
    }

    public function test_index_filters_by_type_and_year(): void
    {
        $person = Person::factory()->create();

        Publication::factory()->for($person)->create([
            'title' => 'Journal Match',
            'publication_type' => PublicationType::JournalArticle,
            'publication_year' => 2024,
            'status' => ContentStatus::Published,
        ]);
        Publication::factory()->for($person)->create([
            'title' => 'Conference NonMatch',
            'publication_type' => PublicationType::ConferencePaper,
            'publication_year' => 2023,
            'status' => ContentStatus::Published,
        ]);

        $response = $this->get('/publications?type=journal_article&year=2024');

        $response->assertSee('Journal Match');
        $response->assertDontSee('Conference NonMatch');
    }

    public function test_index_search_filters_by_title(): void
    {
        $person = Person::factory()->create();

        Publication::factory()->for($person)->create([
            'title' => 'Deep Learning Advances',
            'status' => ContentStatus::Published,
        ]);
        Publication::factory()->for($person)->create([
            'title' => 'Something Unrelated',
            'status' => ContentStatus::Published,
        ]);

        $response = $this->get('/publications?search=Deep+Learning');

        $response->assertSee('Deep Learning Advances');
        $response->assertDontSee('Something Unrelated');
    }

    public function test_show_page_displays_a_published_publication(): void
    {
        $person = Person::factory()->create();
        $publication = Publication::factory()->for($person)->create([
            'title' => 'A Visible Detail Page',
            'status' => ContentStatus::Published,
        ]);

        $this->get("/publications/{$publication->slug}")
            ->assertOk()
            ->assertSee('A Visible Detail Page');
    }

    public function test_draft_publication_detail_page_is_not_found(): void
    {
        $person = Person::factory()->create();
        $publication = Publication::factory()->for($person)->create([
            'status' => ContentStatus::Draft,
        ]);

        $this->get("/publications/{$publication->slug}")->assertNotFound();
    }

    public function test_index_paginates_results(): void
    {
        $person = Person::factory()->create();

        Publication::factory()->for($person)->count(20)->create([
            'status' => ContentStatus::Published,
        ]);

        $response = $this->get('/publications');

        $response->assertOk();
        $this->assertCount(15, $response->viewData('publications'));
    }
}
