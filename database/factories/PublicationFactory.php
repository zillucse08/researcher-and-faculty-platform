<?php

namespace Database\Factories;

use App\Enums\ContentStatus;
use App\Enums\PublicationType;
use App\Models\Publication;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Publication>
 */
class PublicationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'publication_type' => PublicationType::JournalArticle,
            'title' => fake()->sentence(6),
            'status' => ContentStatus::Draft,
            'publication_year' => fake()->numberBetween(2015, 2026),
        ];
    }
}
