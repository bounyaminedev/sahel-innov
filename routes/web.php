<?php

use App\Http\Controllers\Admin\CompteController;
use App\Http\Controllers\Admin\MentorProjetController;
use App\Http\Controllers\Admin\ValidationProjetController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CommentaireController;
use App\Http\Controllers\JalonController;
use App\Http\Controllers\Mentor\ProjetController as MentorProjetsController;
use App\Http\Controllers\ProjetController;
use App\Http\Controllers\SuiviProjetController;
use App\Http\Controllers\VitrineController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (! Auth::check()) {
        return redirect()->route('connexion.create');
    }

    return Auth::user()->isMentor()
        ? redirect()->route('mentor.projets.index')
        : redirect('/projets');
})->name('accueil');

Route::get('/vitrine', [VitrineController::class, 'index'])
    ->name('vitrine.index');

Route::get('/vitrine/{projet}', [VitrineController::class, 'show'])
    ->name('vitrine.show');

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

Route::middleware('auth')->group(function () {
    Route::get('/projets', [ProjetController::class, 'index'])
        ->name('projets.index');

    Route::get('/projets/creer', [ProjetController::class, 'create'])
        ->name('projets.create');

    Route::post('/projets', [ProjetController::class, 'store'])
        ->name('projets.store');

    Route::get('/projets/{projet}', [ProjetController::class, 'show'])
        ->name('projets.show');

    Route::get('/projets/{projet}/modifier', [ProjetController::class, 'edit'])
        ->name('projets.edit');

    Route::put('/projets/{projet}', [ProjetController::class, 'update'])
        ->name('projets.update');

    Route::post('/projets/{projet}/soumettre', [ProjetController::class, 'soumettre'])
        ->name('projets.soumettre');

    Route::get('/projets/{projet}/suivi', [SuiviProjetController::class, 'show'])
        ->name('projets.suivi');

    Route::post('/projets/{projet}/jalons', [JalonController::class, 'store'])
        ->name('projets.jalons.store');

    Route::put('/projets/{projet}/jalons/{jalon}', [JalonController::class, 'update'])
        ->scopeBindings()
        ->name('projets.jalons.update');

    Route::patch('/projets/{projet}/jalons/{jalon}/terminer', [JalonController::class, 'terminer'])
        ->scopeBindings()
        ->name('projets.jalons.terminer');

    Route::post('/projets/{projet}/jalons/{jalon}/commentaires', [CommentaireController::class, 'store'])
        ->scopeBindings()
        ->name('projets.jalons.commentaires.store');
});

Route::get('/mentor/projets', [MentorProjetsController::class, 'index'])
    ->middleware('auth')
    ->name('mentor.projets.index');

Route::middleware('auth')
    ->prefix('administration/projets')
    ->name('admin.projets.')
    ->group(function () {
        Route::get('/', [ValidationProjetController::class, 'index'])
            ->name('index');

        Route::get('/mentors', [MentorProjetController::class, 'index'])
            ->name('mentors.index');

        Route::patch('/{projet}/mentor', [MentorProjetController::class, 'update'])
            ->name('mentor.update');

        Route::post('/{projet}/valider', [ValidationProjetController::class, 'valider'])
            ->name('valider');

        Route::post('/{projet}/rejeter', [ValidationProjetController::class, 'rejeter'])
            ->name('rejeter');
    });

Route::middleware('auth')
    ->prefix('administration/comptes')
    ->name('admin.comptes.')
    ->group(function () {
        Route::get('/', [CompteController::class, 'index'])
            ->name('index');

        Route::patch('/{user}/role', [CompteController::class, 'updateRole'])
            ->name('role.update');
    });
