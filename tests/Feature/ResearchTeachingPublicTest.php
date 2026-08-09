<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Person;
use App\Models\Publication;
use App\Models\ResearchInterest;
use App\Models\ResearchProject;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ResearchTeachingPublicTest extends TestCase
{
    use RefreshDatabase;

    public function test_research_index_shows_interests_and_featured_projects(): void
    {
        $person = Person::factory()->create();
        ResearchInterest::factory()->for($person)->create(['name' => 'Quantum Computing']);
        ResearchProject::factory()->for($person)->create([
            'title' => 'Featured Project Alpha',
            'is_featured' => true,
        ]);
        ResearchProject::factory()->for($person)->create([
            'title' => 'Non Featured Project',
            'is_featured' => false,
        ]);

        $response = $this->get('/research');

        $response->assertOk();
        $response->assertSee('Quantum Computing');
        $response->assertSee('Featured Project Alpha');
        $response->assertDontSee('Non Featured Project');
    }

    public function test_projects_index_lists_all_projects(): void
    {
        $person = Person::factory()->create();
        ResearchProject::factory()->for($person)->create(['title' => 'Listed Project']);

        $this->get('/research/projects')
            ->assertOk()
            ->assertSee('Listed Project');
    }

    public function test_project_detail_shows_related_publication(): void
    {
        $person = Person::factory()->create();
        $project = ResearchProject::factory()->for($person)->create(['title' => 'Detail Project']);
        $publication = Publication::factory()->for($person)->create(['title' => 'Linked Paper']);
        $project->publications()->attach($publication->id);

        $this->get("/research/projects/{$project->slug}")
            ->assertOk()
            ->assertSee('Detail Project')
            ->assertSee('Linked Paper');
    }

    public function test_teaching_index_separates_current_and_previous_courses(): void
    {
        $person = Person::factory()->create();
        Course::factory()->for($person)->create(['title' => 'Current Course', 'is_current' => true]);
        Course::factory()->for($person)->create(['title' => 'Old Course', 'is_current' => false]);

        $response = $this->get('/teaching');

        $response->assertOk();
        $response->assertSee('Current Course');
        $response->assertSee('Old Course');
        $response->assertSeeInOrder(['Current Courses', 'Current Course', 'Previous Courses', 'Old Course']);
    }

    public function test_teaching_index_handles_no_person_gracefully(): void
    {
        $this->get('/teaching')
            ->assertOk()
            ->assertSee('No teaching information has been published yet.');
    }
}
