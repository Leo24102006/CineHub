<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Participe>
 */
class ParticipeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'film_id' => Film::factory(),
            'acteur_id' => Acteur::factory(),
            'role' => $this->faker->jobTitle(), // Ex: "Cascadeur"
            'note' => $this->faker->numberBetween(1, 5),
        ];
    }
}
