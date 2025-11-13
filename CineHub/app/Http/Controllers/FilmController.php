<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Film;

class FilmController extends Controller
{
    public function index()
    {
        $films = Film::all();
        return view('films.index', ['films' => $films]);
    }

    public function rechercheId($id)
    {
        $film = Film::find($id); 
        if (!$film) {
            return redirect()->route('films.index')->with('error', 'Film non trouvé');
        }

        return view('films.show', compact('film'));
    }

    public function rechercheTitre($titre)
    {
        $film = Film::where('titre' , 'like', "%$titre%")->first();

        if (!$film) {
            return redirect()->route('films.index')->with('error', 'Film non trouvé');
        }

        return view('films.show', compact('film'));
    }
}
