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

        $films = $query->with('medias')->get();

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

    public function create()
    {
        return view('films.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'titre' => 'required|string|max:255',
            'date_sortie' => 'required|date',
            'synopsis' => 'required|string',
            'duree' => 'required|integer',
            'note' => 'required|numeric|min:0|max:5',
            'media' => 'nullable|string'
        ]);

        Film::create($request->all());

        return redirect()->route('films.index')->with('success', 'Film créé avec succès.');
    }

    public function show(Film $film)
    {
        return view('films.show', compact('film'));
    }

    public function edit(Film $film)
    {
        return view('films.edit', compact('film'));
    }

    public function update(Request $request, Film $film)
    {
        $validated = $request->validate([
            'titre' => 'required|string|max:255',
            'description' => 'nullable|string',
            'synopsis' => 'required|string',
            'genre' => 'nullable|string|max:255',
            'date_sortie' => 'required|date',
            'duree' => 'required|integer',
            'note' => 'required|numeric|min:0|max:10',
        ]);
        $film->update($validated);
        return redirect()->route('films.index')->with('success', 'Film mis à jour avec succès.');;
    }

    public function destroy(Film $film)
    {
        $film->delete();
        return redirect()->route('films.index')->with('success', 'Film supprimé avec succès.');
    }


}
