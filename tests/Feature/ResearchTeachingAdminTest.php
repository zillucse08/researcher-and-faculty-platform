<?php

namespace Tests\Feature;

use App\Models\Person;
use App\Models\Publication;
use App\Models\ResearchProject;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class ResearchTeachingAdminTest extends TestCase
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
            ['/admin/research-projects'],
            ['/admin/courses'],
        ];
    }

    public function test_research_project_create_is_blocked_until_a_person_exists(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get('/admin/research-projects/create')->assertForbidden();
    }

    public function test_admin_can_attach_a_publication_to_a_research_project(): void
    {
        $this->actingAs(User::factory()->create());
        $person = Person::factory()->create();
        $project = ResearchProject::factory()->for($person)->create();
        $publication = Publication::factory()->for($person)->create();

        $project->publications()->attach($publication->id);

        $this->assertTrue($project->fresh()->publications->contains($publication));
        $this->assertTrue($publication->fresh()->researchProjects->contains($project));
    }
}
