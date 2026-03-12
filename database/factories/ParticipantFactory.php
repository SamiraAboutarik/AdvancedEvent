<?php

namespace Database\Factories;

use App\Models\Participant;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Participant>
 */
class ParticipantFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
{
    return [
        'nomPart' => $this->fake()->lastName(),
        'prenomPart' => $this->fake()->firstName(),
        'sexePart' => $this->fake()->randomElement(['Homme','Femme']),
        'telPart' => $this->fake()->phoneNumber(),
        'emailPart' => $this->fake()->unique()->safeEmail(),
    ];

}
}
