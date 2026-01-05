<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Genre;
class GenreSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // On utilise un tableau associatif : "Nom du genre" => "Sa description"
        $genres = [
            'Action' => 'Des films rythmés par des courses-poursuites, des combats et des cascades spectaculaires.',
            'Comédie' => 'Des films légers conçus pour faire rire le public à travers l\'humour et des situations cocasses.',
            'Drame' => 'Des histoires sérieuses qui mettent l\'accent sur le développement des personnages et les émotions fortes.',
            'Horreur' => 'Des films conçus pour susciter la peur, l\'effroi et le dégoût chez les spectateurs.',
            'Science-Fiction' => 'Des récits basés sur des spéculations scientifiques, des futurs dystopiques ou des voyages spatiaux.',
            'Thriller' => 'Un genre qui maintient le spectateur sous tension avec du suspense et des rebondissements.',
            'Animation' => 'Des films réalisés image par image ou par ordinateur, souvent destinés à la famille.'
        ];

        foreach ($genres as $nom => $description) {
            Genre::firstOrCreate(
                ['nom' => $nom],
                ['description' => $description]
            );
        }
    }
}
