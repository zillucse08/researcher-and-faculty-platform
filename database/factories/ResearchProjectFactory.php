<?php

namespace Database\Factories;

use App\Enums\ProjectStatus;
use App\Models\ResearchProject;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ResearchProject>
 */
class ResearchProjectFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(4),
            'status' => ProjectStatus::Ongoing,
            'is_featured' => false,
        ];
    }
}
