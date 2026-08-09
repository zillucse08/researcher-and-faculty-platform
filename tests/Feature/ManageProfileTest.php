<?php

namespace Tests\Feature;

use App\Filament\Pages\ManageProfile;
use App\Models\Person;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class ManageProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_creates_the_person_record_on_first_save(): void
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->create());

        Livewire::test(ManageProfile::class)
            ->fillForm([
                'display_name' => 'Dr. Jane Researcher',
                'professional_title' => 'Associate Professor',
                'email' => 'jane@example.test',
                'profile_photo_path' => UploadedFile::fake()->image('photo.jpg'),
                'cv_path' => UploadedFile::fake()->create('cv.pdf', 100, 'application/pdf'),
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $person = Person::owner();

        $this->assertNotNull($person);
        $this->assertSame('Dr. Jane Researcher', $person->display_name);
        $this->assertNotNull($person->profilePhoto);
        $this->assertNotNull($person->cv);
        Storage::disk('public')->assertExists($person->profilePhoto->path);
        Storage::disk('public')->assertExists($person->cv->path);
    }

    public function test_it_updates_the_existing_person_without_duplicating_on_resave(): void
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->create());
        Person::factory()->create(['display_name' => 'Original Name']);

        Livewire::test(ManageProfile::class)
            ->fillForm(['display_name' => 'Updated Name'])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertSame(1, Person::count());
        $this->assertSame('Updated Name', Person::owner()->display_name);
    }
}
