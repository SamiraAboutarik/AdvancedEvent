<?php

namespace Database\Factories;

use App\Models\Atelier;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Atelier>
 */
class AtelierFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
{
    return [
        'nomAtelier' => $this->faker->word(),
        'descriptionAtelier' => $this->faker->sentence(),
        'evenement_id' => \App\Models\Evenement::factory()
    ];
}
}
