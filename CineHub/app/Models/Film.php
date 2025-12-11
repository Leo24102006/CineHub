<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Film extends Model
{
    use HasFactory;

    protected $fillable = ['titre', 'description', 'annee_sortie', 'realisateur']; // etc.

    // 1 Film a plusieurs Medias
    public function medias()
    {
        return $this->hasMany(Media::class);
    }

    // 1 Film a plusieurs Genres
    public function genres()
    {
        return $this->belongsToMany(Genre::class, 'film_genre');
    }

    public function acteurs()
    {
        return $this->belongsToMany(Acteur::class, 'participes') // ou 'participe' selon ta table
        ->using(Participe::class)
            ->withPivot('role', 'note')
            ->withTimestamps();
    }

}
