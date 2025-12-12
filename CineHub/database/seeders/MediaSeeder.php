<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Media;
use App\Models\Film;
class MediaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. On récupère tous les films déjà créés
        $films = Film::all();

        // 2. On boucle sur chaque film pour lui créer des médias
        foreach ($films as $film) {

            // --- Création d'une Affiche (Image) ---
            Media::create([
                'film_id' => $film->id,
                'type' => 'image',
                'url' => 'https://placehold.co/600x900/png?text=' . urlencode($film->titre),
                'description' => 'Affiche officielle',
            ]);

            // On ajoute une vidéo seulement pour 1 film sur 2
            if (rand(0, 1)) {
                Media::create([
                    'film_id' => $film->id,
                    'type' => 'video',
                    // Une vidéo de test libre de droits
                    'url' => 'https://www.w3schools.com/html/mov_bbb.mp4',
                    'description' => 'Bande-annonce HD',
                ]);
            }
        }
    }
}
