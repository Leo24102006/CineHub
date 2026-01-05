<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Film;
use App\Models\Acteur;

class ParticipeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $films = Film::all();
        $acteurs = Acteur::all();

        if($films->count() > 0 && $acteurs->count() > 0) {
            foreach ($films as $film) {
                // On prend entre 2 et 5 acteurs au hasard
                $acteursAleatoires = $acteurs->random(rand(2, 5));

                foreach ($acteursAleatoires as $acteur) {
                    // On attache l'acteur au film avec les détails (rôle, note)
                    $film->acteurs()->attach($acteur->id, [
                        'role' => fake()->jobTitle(), // Génère un rôle
                        'note' => rand(1, 5)          // Note entre 1 et 5
                    ]);
                }
            }
        }
    }

}
