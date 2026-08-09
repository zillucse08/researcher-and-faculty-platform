<?php

namespace Tests\Feature;

use App\Enums\ContentStatus;
use App\Models\NewsPost;
use App\Models\Person;
use App\Models\Publication;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeoTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_has_canonical_and_open_graph_tags(): void
    {
        Person::factory()->create(['display_name' => 'Dr. Jane Researcher']);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('rel="canonical"', false);
        $response->assertSee('property="og:title"', false);
        $response->assertSee('property="og:url"', false);
    }

    public function test_home_page_includes_person_structured_data(): void
    {
        Person::factory()->create(['display_name' => 'Dr. Jane Researcher']);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('application/ld+json', false);
        $response->assertSee('"@type":"Person"', false);
        $response->assertSee('Dr. Jane Researcher', false);
    }

    public function test_publication_show_includes_scholarly_article_structured_data(): void
    {
        $person = Person::factory()->create();
        $publication = Publication::factory()->for($person)->create([
            'title' => 'A Structured Data Paper',
            'status' => ContentStatus::Published,
        ]);

        $response = $this->get("/publications/{$publication->slug}");

        $response->assertOk();
        $response->assertSee('"@type":"ScholarlyArticle"', false);
        $response->assertSee('A Structured Data Paper', false);
    }

    public function test_news_show_includes_news_article_structured_data(): void
    {
        $person = Person::factory()->create();
        $post = NewsPost::factory()->for($person)->create([
            'title' => 'A Structured Data News Item',
            'status' => ContentStatus::Published,
        ]);

        $response = $this->get("/news/{$post->slug}");

        $response->assertOk();
        $response->assertSee('"@type":"NewsArticle"', false);
        $response->assertSee('A Structured Data News Item', false);
    }

    public function test_sitemap_lists_static_and_published_content_only(): void
    {
        $person = Person::factory()->create();
        $published = Publication::factory()->for($person)->create([
            'status' => ContentStatus::Published,
        ]);
        $draft = Publication::factory()->for($person)->create([
            'status' => ContentStatus::Draft,
        ]);

        $response = $this->get('/sitemap.xml');

        $response->assertOk();
        $response->assertHeader('Content-Type', 'application/xml');
        $response->assertSee(route('home'), false);
        $response->assertSee(route('publications.show', $published), false);
        $response->assertDontSee(route('publications.show', $draft), false);
    }

    public function test_robots_txt_disallows_admin_and_references_sitemap(): void
    {
        $response = $this->get('/robots.txt');

        $response->assertOk();
        $response->assertSee('Disallow: /admin');
        $response->assertSee('Sitemap:');
    }

    public function test_security_headers_are_present(): void
    {
        $response = $this->get('/');

        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
    }

    public function test_custom_404_page_is_used_for_missing_routes(): void
    {
        $response = $this->get('/this-route-does-not-exist');

        $response->assertNotFound();
        $response->assertSee('Page not found');
    }

    public function test_custom_403_page_is_used_for_forbidden_actions(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->get('/admin/education/create');

        $response->assertForbidden();
        $response->assertSee('Access denied');
    }
}
