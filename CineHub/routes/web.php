<?php



use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FilmController;

// Page d’accueil
Route::view('/', 'accueil');

// Page de présentation
Route::view('/presentation', 'presentation');

// Page de contact
Route::view('/contact', 'contact');

Route::get('/films', [FilmController::class,'index'])->name('films.index');
Route::get('/films/id/{id}', [FilmController::class, 'rechercheId'])->name('films.rechercheId');
Route::get('/films/titre/{titre}', [FilmController::class, 'rechercheTitre'])->name('films.rechercheTitre');