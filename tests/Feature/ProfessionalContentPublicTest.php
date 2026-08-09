<?php

namespace Tests\Feature;

use App\Enums\ContentStatus;
use App\Models\NewsPost;
use App\Models\Person;
use App\Models\ProfessionalActivity;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfessionalContentPublicTest extends TestCase
{
    use RefreshDatabase;

    public function test_news_index_shows_only_published_posts(): void
    {
        $person = Person::factory()->create();
        NewsPost::factory()->for($person)->create([
            'title' => 'Visible News',
            'status' => ContentStatus::Published,
            'published_at' => now(),
        ]);
        NewsPost::factory()->for($person)->create([
            'title' => 'Hidden Draft News',
            'status' => ContentStatus::Draft,
        ]);

        $response = $this->get('/news');

        $response->assertOk();
        $response->assertSee('Visible News');
        $response->assertDontSee('Hidden Draft News');
    }

    public function test_news_show_displays_published_post(): void
    {
        $person = Person::factory()->create();
        $post = NewsPost::factory()->for($person)->create([
            'title' => 'A News Detail Page',
            'status' => ContentStatus::Published,
        ]);

        $this->get("/news/{$post->slug}")
            ->assertOk()
            ->assertSee('A News Detail Page');
    }

    public function test_draft_news_detail_is_not_found(): void
    {
        $person = Person::factory()->create();
        $post = NewsPost::factory()->for($person)->create(['status' => ContentStatus::Draft]);

        $this->get("/news/{$post->slug}")->assertNotFound();
    }

    public function test_activities_index_lists_activities(): void
    {
        $person = Person::factory()->create();
        ProfessionalActivity::factory()->for($person)->create(['title' => 'Keynote Talk']);

        $this->get('/activities')
            ->assertOk()
            ->assertSee('Keynote Talk');
    }

    public function test_activities_index_handles_no_person_gracefully(): void
    {
        $this->get('/activities')
            ->assertOk()
            ->assertSee('No professional activities have been published yet.');
    }
}
