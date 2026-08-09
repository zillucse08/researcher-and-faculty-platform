<?php

namespace Tests\Feature;

use App\Mail\ContactMessageReceived;
use App\Models\ContactMessage;
use App\Models\Person;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ContactFormTest extends TestCase
{
    use RefreshDatabase;

    public function test_contact_page_loads(): void
    {
        $this->get('/contact')->assertOk()->assertSee('Contact');
    }

    public function test_a_visitor_can_submit_the_contact_form(): void
    {
        Mail::fake();
        Person::factory()->create(['email' => 'owner@example.test']);

        $response = $this->post('/contact', [
            'name' => 'Jane Visitor',
            'email' => 'jane@example.test',
            'subject' => 'collaboration',
            'message' => 'I would like to discuss a potential collaboration.',
        ]);

        $response->assertRedirect('/contact');
        $this->assertDatabaseHas('contact_messages', [
            'name' => 'Jane Visitor',
            'email' => 'jane@example.test',
        ]);
        Mail::assertSent(ContactMessageReceived::class);
    }

    public function test_validation_requires_name_email_and_message(): void
    {
        $response = $this->post('/contact', []);

        $response->assertSessionHasErrors(['name', 'email', 'message']);
        $this->assertSame(0, ContactMessage::count());
    }

    public function test_honeypot_field_silently_rejects_bots(): void
    {
        Mail::fake();

        $response = $this->post('/contact', [
            'name' => 'Bot',
            'email' => 'bot@example.test',
            'message' => 'spam message',
            'website' => 'http://spam.example.com',
        ]);

        $response->assertRedirect('/contact');
        $this->assertSame(0, ContactMessage::count());
        Mail::assertNothingSent();
    }

    public function test_no_email_is_sent_when_no_person_profile_exists(): void
    {
        Mail::fake();

        $this->post('/contact', [
            'name' => 'Jane Visitor',
            'email' => 'jane@example.test',
            'message' => 'Hello there.',
        ]);

        $this->assertDatabaseCount('contact_messages', 1);
        Mail::assertNothingSent();
    }

    public function test_submissions_are_rate_limited(): void
    {
        $payload = [
            'name' => 'Jane Visitor',
            'email' => 'jane@example.test',
            'message' => 'Hello there.',
        ];

        for ($i = 0; $i < 5; $i++) {
            $this->post('/contact', $payload);
        }

        $response = $this->post('/contact', $payload);

        $response->assertStatus(429);
    }
}
