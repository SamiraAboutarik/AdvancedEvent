<?php

namespace Database\Factories;

use App\Models\Evenement;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Expert;
/**
 * @extends Factory<Evenement>
 */
class EvenementFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
{
    return [
        'theme' => $this->fake()->sentence(),
        'date_debut' => $this->fake()->date(),
        'date_fin' => $this->fake()->date(),
        'description' => $this->fake()->paragraph(),
        'cout_journalier' => $this->fake()->numberBetween(200,1000),
        'expert_id' => Expert::factory(),
    ];
}
}
