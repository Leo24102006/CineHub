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

