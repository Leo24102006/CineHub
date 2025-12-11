<?php

namespace Database\Factories;

use App\Models\Commentaire;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Commentaire>
 */
class CommentaireFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     */
    protected $model = Commentaire::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'film_id' => null,
            'user_id' => null,
            'content' => fake()->paragraph(1), // un petit texte
            'note' => fake()->randomFloat(1, 0, 5), // note entre 0.0 et 5.0
            'statut' => 'attente', // statut par défaut
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
