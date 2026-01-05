<?php


use App\Http\Controllers\FilmController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Request;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\ProfilController;
use App\Http\Controllers\MediaController;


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


Route::post('/logout', function () {
    Auth::guard('web')->logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/');
})->name('logout');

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

Route::middleware(['auth'])->prefix('media')->group(function () {
    Route::get('/profil', [ProfilController::class, 'show'])->name('profil.show');
    Route::get('/profil/edit', [ProfilController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [ProfilController::class, 'updateProfil'])->name('profil.update');
    Route::put('/profil/password', [ProfilController::class, 'updatePassword'])->name('profil.updatePassword');
    Route::delete('/profil', [ProfilController::class, 'destroy'])->name('profil.destroy');
    Route::post('/upload', [MediaController::class, 'upload'])->name('medias.upload');
    Route::delete('/{id}', [MediaController::class, 'delete'])->name('medias.delete');
});

