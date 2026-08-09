<?php

namespace Tests\Feature;

use App\Enums\AffiliationType;
use App\Enums\ContentStatus;
use App\Models\Award;
use App\Models\NewsPost;
use App\Models\Person;
use App\Models\Publication;
use App\Models\ResearchInterest;
use App\Models\ResearchProject;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomePageTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_handles_no_person_gracefully(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('This site profile has not been configured yet.');
    }

    public function test_home_shows_featured_content_only(): void
    {
        $person = Person::factory()->create(['display_name' => 'Dr. Jane Researcher']);

        $person->academicAffiliations()->create([
            'title' => 'Professor',
            'organization' => 'University of Example',
            'affiliation_type' => AffiliationType::AcademicAppointment,
            'is_primary' => true,
            'is_current' => true,
        ]);

        ResearchInterest::factory()->for($person)->create(['name' => 'Featured Interest', 'is_featured' => true]);

        Publication::factory()->for($person)->create([
            'title' => 'Featured Paper',
            'status' => ContentStatus::Published,
            'is_featured' => true,
        ]);
        Publication::factory()->for($person)->create([
            'title' => 'Non Featured Paper',
            'status' => ContentStatus::Published,
            'is_featured' => false,
        ]);

        ResearchProject::factory()->for($person)->create(['title' => 'Featured Project', 'is_featured' => true]);

        Award::factory()->for($person)->create(['title' => 'Featured Award', 'is_featured' => true]);

        NewsPost::factory()->for($person)->create([
            'title' => 'Featured News Item',
            'status' => ContentStatus::Published,
            'published_at' => now(),
        ]);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Dr. Jane Researcher');
        $response->assertSee('University of Example');
        $response->assertSee('Featured Interest');
        $response->assertSee('Featured Paper');
        $response->assertDontSee('Non Featured Paper');
        $response->assertSee('Featured Project');
        $response->assertSee('Featured Award');
        $response->assertSee('Featured News Item');
    }
}
