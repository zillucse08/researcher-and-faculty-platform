<?php

namespace Database\Factories;

use App\Enums\ProfessionalActivityType;
use App\Models\ProfessionalActivity;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ProfessionalActivity>
 */
class ProfessionalActivityFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'activity_type' => ProfessionalActivityType::InvitedTalk,
            'title' => fake()->sentence(3),
            'is_featured' => false,
        ];
    }
}
