<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Film>
 */
class FilmFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'titre' => fake()->words(rand(2, 4), true), // Titre de 2 à 4 mots
            'date_sortie' => fake()->date('Y-m-d', '-5 years'), // Date dans les 5 dernières années
            'synopsis' => fake()->paragraph(3), // Synopsis avec 3 phrases
            'genre' => fake()->words(rand(1, 1), true),
            'duree' => fake()->numberBetween(80, 180), // Durée entre 80 et 180 minutes
            'note' => fake()->randomFloat(1, 1, 5), // Note entre 1.0 et 5.0 avec 1 décimale
            'media' => "https://picsum.photos/600/900?random=" . fake()->unique()->numberBetween(1, 9999),

        ];
    }
}
