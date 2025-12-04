<?php

use App\Http\Controllers\ProfilController;
use App\Http\Controllers\CreateNewUser;
use App\Http\Controllers\FilmController;
use Illuminate\Support\Facades\Route;

// Page d’accueil
Route::view('/', 'accueil');

// Page de présentation
Route::view('/presentation', 'presentation');

// Page de contact
Route::view('/contact', 'contact');


Route::get('/films', [FilmController::class,'index'])->name('films.index');
Route::get('/films/id/{id}', [FilmController::class, 'rechercheId'])->name('films.rechercheId');
Route::get('/films/titre/{titre}', [FilmController::class, 'rechercheTitre'])->name('films.rechercheTitre');
Route::resource('films', FilmController::class);
Route::get('/user', [ProfilController::class, 'show'])->name('auth.show');
Route::get('/user/signin/', [CreateNewUser::class, 'create'])->name('auth.register');




// Afficher le formulaire "Mot de passe oublié"
Route::get('/forgot-password', [PasswordResetLinkController::class, 'create'])
    ->middleware(['guest'])
    ->name('password.request');

// Traiter la demande d'envoi du lien de réinitialisation
Route::post('/forgot-password', [PasswordResetLinkController::class, 'store'])
    ->middleware(['guest'])
    ->name('password.email');

// Afficher le formulaire de réinitialisation (avec le token)
Route::get('/reset-password/{token}', [NewPasswordController::class, 'create'])
    ->middleware(['guest'])
    ->name('password.reset');

// Traiter la réinitialisation du mot de passe
Route::post('/reset-password', [NewPasswordController::class, 'store'])
    ->middleware(['guest'])
    ->name('password.store');
