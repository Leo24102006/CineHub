<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Supprimer tous les utilisateurs avant de créer
        User::truncate();

        User::factory()->create([
            'name' => 'Test User',
            'firstname' => 'Test ',
            'email' => 'test@example.com',
            'password' => bcrypt('password'),
        ]);

        $this->call([
            GenreSeeder::class,
            ActeurSeeder::class,
            FilmSeeder::class,
            ParticipeSeeder::class,
            MediaSeeder::class,
        ]);

    }
}
