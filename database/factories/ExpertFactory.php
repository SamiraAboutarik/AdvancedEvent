<?php

namespace Database\Factories;

use App\Models\Expert;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Expert>
 */
class ExpertFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
{
    return [
        'nomExp' => $this->fake()->lastName(),
        'prenomExp' => $this->fake()->firstName(),
        'telExp' => $this->fake()->phoneNumber(),
        'specialiteExp' => $this->fake()->word(),
        'emailExp' => $this->faker->unique()->safeEmail(),

    ];
}
}
