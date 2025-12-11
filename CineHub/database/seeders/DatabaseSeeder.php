<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Film;
use App\Models\Commentaire;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Supprimer tous les utilisateurs et commentaires avant de créer
        Commentaire::truncate();
        User::truncate();
        Film::truncate();

        // 1. Créer des utilisateurs avec rôles différents
        $admin = User::factory()->create([
            'name' => 'Admin',
            'firstname' => 'Admin',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
            'role' => 'admin'
        ]);

        $manager = User::factory()->create([
            'name' => 'Manager',
            'firstname' => 'Manager',
            'email' => 'manager@example.com',
            'password' => bcrypt('password'),
            'role' => 'manager'
        ]);

        $user = User::factory()->create([
            'name' => 'Utilisateur',
            'firstname' => 'User',
            'email' => 'user@example.com',
            'password' => bcrypt('password'),
            'role' => 'user'
        ]);

        // 2. Créer les films via FilmSeeder
        $this->call(FilmSeeder::class);

        // 3. Récupérer tous les films créés
        $films = Film::all();

        // 4. Créer des commentaires pour chaque film
        foreach ($films as $film) {
            Commentaire::factory()->create([
                'film_id' => $film->id,
                'user_id' => $user->id,
                'content' => 'Super film !',
                'note' => 4.5,
                'statut' => 'valide'
            ]);

            Commentaire::factory()->create([
                'film_id' => $film->id,
                'user_id' => $manager->id,
                'content' => 'À valider.',
                'note' => 3.0,
                'statut' => 'attente'
            ]);
        }
    }
}
