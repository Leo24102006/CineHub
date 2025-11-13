<?php

namespace Database\Seeders;

use App\Models\Film;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FilmSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Film::factory()->create([
            'titre' => 'Inception',
            'date_sortie' => '2010-07-16',
            'synopsis' => 'A thief who steals corporate secrets through the use of dream-sharing technology is given the inverse task of planting an idea into the mind of a C.E.O.',
            'duree' => 148,
            'note' => 4.8,
        ]);

        Film::factory()->create([
            'titre' => 'The Shawshank Redemption',
            'date_sortie' => '1994-09-23',
            'synopsis' => 'Two imprisoned men bond over a number of years, finding solace and eventual redemption through acts of common decency.',
            'duree' => 142,
            'note' => 4.9,
        ]);

        Film::factory()->create([
            'titre' => 'The Dark Knight',
            'date_sortie' => '2008-07-18',
            'synopsis' => 'When the menace known as the Joker wreaks havoc and chaos on the people of Gotham, Batman must accept one of the greatest psychological and physical tests of his ability to fight injustice.',
            'duree' => 152,
            'note' => 4.7,
        ]);

        Film::factory()->create([
            'titre' => 'Pulp Fiction',
            'date_sortie' => '1994-10-14',
            'synopsis' => 'The lives of two mob hitmen, a boxer, a gangster and his wife intertwine in four tales of violence and redemption.',
            'duree' => 154,
            'note' => 4.6,
        ]);

        Film::factory()->create([
            'titre' => 'Forrest Gump',
            'date_sortie' => '1994-07-06',
            'synopsis' => 'The presidencies of Kennedy and Johnson, the Vietnam War, and other historical events unfold from the perspective of an Alabama man with an IQ of 75.',
            'duree' => 142,
            'note' => 4.5,
        ]);

        Film::factory()->create([
            'titre' => 'The Matrix',
            'date_sortie' => '1999-03-31',
            'synopsis' => 'A computer hacker learns from mysterious rebels about the true nature of his reality and his role in the war against its controllers.',
            'duree' => 136,
            'note' => 4.6,
        ]);

        Film::factory()->create([
            'titre' => 'Interstellar',
            'date_sortie' => '2014-11-07',
            'synopsis' => 'A team of explorers travel through a wormhole in space in an attempt to ensure humanity\'s survival.',
            'duree' => 169,
            'note' => 4.7,
        ]);

        Film::factory()->create([
            'titre' => 'Parasite',
            'date_sortie' => '2019-05-30',
            'synopsis' => 'Greed and class discrimination threaten the newly formed symbiotic relationship between the wealthy Park family and the destitute Kim clan.',
            'duree' => 132,
            'note' => 4.8,
        ]);
    }
}
