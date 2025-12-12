<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Film;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Media>
 */
class MediaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'type' => $this->faker->randomElement(['image', 'video']),
            // On utilise une image placeholder en ligne pour tester
            'url' => 'https://placehold.co/600x400/png',
            'description' => $this->faker->sentence(),
            'film_id' => Film::factory(),
        ];
    }
}
