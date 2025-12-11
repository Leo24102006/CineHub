<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class GenreSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $genres = ['Action', 'Comédie', 'Drame', 'Horreur', 'Science-Fiction', 'Thriller', 'Animation'];

        foreach ($genres as $g) {
            Genre::firstOrCreate(['nom' => $g]);
        }
    }
}
