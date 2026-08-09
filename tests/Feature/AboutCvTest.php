<?php

namespace Tests\Feature;

use App\Enums\AffiliationType;
use App\Models\Media;
use App\Models\Person;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AboutCvTest extends TestCase
{
    use RefreshDatabase;

    public function test_about_handles_no_person_gracefully(): void
    {
        $this->get('/about')
            ->assertOk()
            ->assertSee('This site profile has not been configured yet.');
    }

    public function test_about_shows_biography_current_affiliations_education_and_experience(): void
    {
        $person = Person::factory()->create(['biography' => 'A long academic biography.']);

        $person->academicAffiliations()->create([
            'title' => 'Professor',
            'organization' => 'University of Example',
            'affiliation_type' => AffiliationType::AcademicAppointment,
            'is_current' => true,
        ]);
        $person->academicAffiliations()->create([
            'title' => 'Former Role',
            'organization' => 'Old University',
            'affiliation_type' => AffiliationType::AcademicAppointment,
            'is_current' => false,
        ]);

        $person->educations()->create([
            'degree' => 'PhD',
            'institution' => 'Graduate University',
        ]);

        $person->experiences()->create([
            'job_title' => 'Postdoctoral Researcher',
            'organization' => 'Research Institute',
        ]);

        $response = $this->get('/about');

        $response->assertOk();
        $response->assertSee('A long academic biography.');
        $response->assertSee('University of Example');
        $response->assertDontSee('Old University');
        $response->assertSee('PhD');
        $response->assertSee('Graduate University');
        $response->assertSee('Postdoctoral Researcher');
    }

    public function test_cv_page_shows_message_when_no_cv_uploaded(): void
    {
        Person::factory()->create();

        $this->get('/cv')
            ->assertOk()
            ->assertSee('No CV has been published yet.');
    }

    public function test_cv_page_shows_download_link_when_cv_exists(): void
    {
        $media = Media::create([
            'disk' => 'public',
            'file_name' => 'cv.pdf',
            'original_name' => 'cv.pdf',
            'mime_type' => 'application/pdf',
        ]);
        Person::factory()->create(['cv_media_id' => $media->id]);

        $response = $this->get('/cv');

        $response->assertOk();
        $response->assertSee('Download CV');
        $response->assertDontSee('No CV has been published yet.');
    }
}
