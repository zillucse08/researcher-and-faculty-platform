<?php

namespace Tests\Feature;

use App\Models\Person;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PersonCachingTest extends TestCase
{
    use RefreshDatabase;

    public function test_owner_cache_reflects_updates_immediately(): void
    {
        $person = Person::factory()->create(['display_name' => 'Original Name']);

        $this->assertSame('Original Name', Person::owner()->display_name);

        $person->update(['display_name' => 'Updated Name']);

        $this->assertSame('Updated Name', Person::owner()->display_name);
    }

    public function test_owner_cache_reflects_deletion(): void
    {
        $person = Person::factory()->create();

        $this->assertNotNull(Person::owner());

        $person->delete();

        $this->assertNull(Person::owner());
    }
}
