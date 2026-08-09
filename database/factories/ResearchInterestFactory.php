<?php

namespace Database\Factories;

use App\Models\ResearchInterest;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ResearchInterest>
 */
class ResearchInterestFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->words(3, true),
            'is_featured' => false,
        ];
    }
}
