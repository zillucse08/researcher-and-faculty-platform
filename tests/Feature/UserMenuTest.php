<?php

namespace Tests\Feature;

use App\Models\Media;
use App\Models\Person;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserMenuTest extends TestCase
{
    use RefreshDatabase;

    public function test_filament_name_falls_back_to_the_login_account_name_without_a_person(): void
    {
        $user = User::factory()->create(['name' => 'Login Account Name']);

        $this->assertSame('Login Account Name', $user->getFilamentName());
        $this->assertNull($user->getFilamentAvatarUrl());
    }

    public function test_filament_name_and_avatar_use_the_academic_person_when_one_exists(): void
    {
        $media = Media::create([
            'disk' => 'public',
            'directory' => 'people',
            'file_name' => 'photo.png',
            'original_name' => 'photo.png',
            'mime_type' => 'image/png',
        ]);
        Person::factory()->create([
            'display_name' => 'Dr. Jane Researcher',
            'profile_photo_media_id' => $media->id,
        ]);
        $user = User::factory()->create(['name' => 'Login Account Name']);

        $this->assertSame('Dr. Jane Researcher', $user->getFilamentName());
        $this->assertNotNull($user->getFilamentAvatarUrl());
    }

    public function test_dashboard_shows_person_name_and_title_in_user_menu_header(): void
    {
        Person::factory()->create([
            'display_name' => 'Dr. Jane Researcher',
            'professional_title' => 'Associate Professor of Computer Science',
        ]);
        $this->actingAs(User::factory()->create());

        $response = $this->get('/admin');

        $response->assertOk();
        $response->assertSee('Dr. Jane Researcher');
        $response->assertSee('Associate Professor of Computer Science');
    }
}
