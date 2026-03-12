<?php

namespace Database\Factories;

use App\Models\Inscription;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Participant;
use App\Models\Evenement;
/**
 * @extends Factory<Inscription>
 */
class InscriptionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
{
    return [
        'dateInscription' => $this->faker->date(),
        'statutInscription' => $this->faker->randomElement(['confirmé','en attente']),
        'participant_id' => Participant::factory(),
        'evenement_id' => Evenement::factory()
    ];
}
}
