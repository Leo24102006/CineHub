<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Film;
use Illuminate\Support\Facades\Cookie;

class FilmController extends Controller
{
    public function index(Request $request)
    {
        $query = Film::query();

        $search = $request->input('search', null);

        $searchCookie = $request->cookie('search', null);

        if (!isset($search) && !isset($searchCookie)) {
            $search = 'All';
        } else {
            if (!isset($search)) {
                $search = $searchCookie;
            }
        }

        Cookie::queue('search', $search, 10); // 10 minutes

        if ($search != 'All') {
            $query->where('titre', 'like', '%' . $search . '%');
        }

        $films = $query->get();

        $searchs = Film::distinct()->pluck('titre');

        return view('films.index', [
            'titre'   => "Liste des films",
            'search'  => $search,
            'searchs' => $searchs,
            'films'   => $films,
        ]);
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

    public function show($id){
        $film = Film::findOrFail($id);
        return view('films.show', compact('film'));
    }
}
