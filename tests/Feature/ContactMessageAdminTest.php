<?php

namespace Tests\Feature;

use App\Filament\Resources\ContactMessageResource;
use App\Models\ContactMessage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactMessageAdminTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected(): void
    {
        $this->get('/admin/contact-messages')->assertRedirect('/admin/login');
    }

    public function test_authenticated_admin_can_view_the_list(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get('/admin/contact-messages')->assertOk();
    }

    public function test_there_is_no_create_route(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get('/admin/contact-messages/create')->assertNotFound();
    }

    public function test_opening_a_message_marks_it_as_read(): void
    {
        $this->actingAs(User::factory()->create());
        $message = ContactMessage::create([
            'name' => 'Jane Visitor',
            'email' => 'jane@example.test',
            'message' => 'Hello there.',
            'is_read' => false,
        ]);

        $this->get("/admin/contact-messages/{$message->id}/edit")->assertOk();

        $this->assertTrue($message->fresh()->is_read);
    }

    public function test_unread_count_shows_as_a_navigation_badge(): void
    {
        ContactMessage::create([
            'name' => 'Jane Visitor',
            'email' => 'jane@example.test',
            'message' => 'Hello there.',
            'is_read' => false,
        ]);
        ContactMessage::create([
            'name' => 'Already Read',
            'email' => 'read@example.test',
            'message' => 'Hello.',
            'is_read' => true,
        ]);

        $this->assertSame('1', ContactMessageResource::getNavigationBadge());
    }
}
