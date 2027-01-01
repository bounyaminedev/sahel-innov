<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return Auth::check()
        ? redirect('/projets')
        : redirect()->route('connexion.create');
})->name('accueil');

Route::middleware('guest')->group(function () {
    Route::get('/inscription', [AuthController::class, 'showInscription'])
        ->name('inscription.create');

    Route::post('/inscription', [AuthController::class, 'inscription'])
        ->middleware('throttle:10,1')
        ->name('inscription.store');

    Route::get('/connexion', [AuthController::class, 'showConnexion'])
        ->name('connexion.create');

    Route::post('/connexion', [AuthController::class, 'connexion'])
        ->name('connexion.store');
});

Route::post('/deconnexion', [AuthController::class, 'deconnexion'])
    ->middleware('auth')
    ->name('deconnexion');
