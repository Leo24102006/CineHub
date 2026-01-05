<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Acteur>
 */
class ActeurFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nom' => $this->faker->name(), // Génère un nom complet (ex: John Doe)
            'date_naissance' => $this->faker->date('Y-m-d', '-20 years'), // Date passée (au moins 20 ans)
            'biographie' => $this->faker->paragraph(3),
        ];
    }
}
