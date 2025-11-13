<?php



use Illuminate\Support\Facades\Route;

// Page d’accueil
Route::view('/', 'accueil');

// Page de présentation
Route::view('/presentation', 'presentation');

// Page de contact
Route::view('/contact', 'contact');

Route::get('/films', function () {
    $films = \App\Models\Film::all();
    return view('films', compact('films'));
});


Route::get('/films', [FilmController::class,'index'])->name('films.index');
Route::get('/films/id/{id}', [FilmController::class, 'rechercheId'])->name('films.rechercheId');
Route::get('/films/titre/{titre}', [FilmController::class, 'rechercheTitre'])->name('films.rechercheTitre');
