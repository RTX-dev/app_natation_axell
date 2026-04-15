<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WelcomeController;
use App\Http\Controllers\AdresseController;
use App\Http\Controllers\ExerciceController;
use App\Http\Controllers\ProgrammeController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ConnectionLogController;
use App\Http\Controllers\JavascriptController;
use App\Http\Controllers\AjouterUserController;


Route::get('/', [WelcomeController::class, 'index']);

Route::get('/confidentialite', function () {
    return view('confidentialite');
})->name('confidentialite');

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified', 'role.redirect'])
    ->name('dashboard');

Route::get('/dashboard-sportif', [DashboardController::class, 'dashboardSportif'])
    ->middleware(['auth', 'verified', 'role.redirect'])
    ->name('dashboard.sportif');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';

Route::get('/ajout-adresse', [AdresseController::class, 'formAjoutAdresse'])
    ->name('adresses.create');
Route::post('/ajout-adresse', [AdresseController::class, 'ajoutAdresse'])
    ->name('adresses.store');

Route::get('/ajout-exercice', [ExerciceController::class, 'formAjoutExercice']);
Route::post('/ajout-exercice', [ExerciceController::class, 'ajoutExercice'])->name('exercices.store');

Route::get('/ajout-programme', [ProgrammeController::class, 'formAjoutProgramme']);
Route::post('/ajout-programme', [ProgrammeController::class, 'ajoutProgramme'])->name('programmes.store');

Route::get('/ajout-user', [UserController::class, 'formAjoutUser'])
    ->middleware(['auth', 'verified'])
    ->name('users.create');
Route::post('/ajout-user', [UserController::class, 'ajoutUser'])
    ->middleware(['auth', 'verified'])
    ->name('users.store');

Route::get('/modifier-programme/{id}', [ProgrammeController::class, 'formModifierProgramme']);
Route::post('/modifier-programme', [ProgrammeController::class, 'ModifierProgramme']);

Route::get('/utilisateur-programme', [UserController::class, 'formUserProgramme']);
Route::post('/utilisateur-programme', [UserController::class, 'ajoutUserProgramme']);

Route::get('/assigner-coach/{sportif}', [UserController::class, 'formAssignerCoach'])
    ->middleware(['auth', 'verified'])
    ->name('sportif.assigner-coach');

Route::post('/assigner-coach/{sportif}', [UserController::class, 'assignerCoach'])
    ->middleware(['auth', 'verified'])
    ->name('sportif.assigner-coach.store');
Route::get('/assigner-programmes/{sportif}', [UserController::class, 'formAssignerProgrammes'])
    ->middleware(['auth', 'verified'])
    ->name('sportif.assigner-programmes');

Route::post('/assigner-programmes/{sportif}', [UserController::class, 'assignerProgrammes'])
    ->middleware(['auth', 'verified'])
    ->name('sportif.assigner-programmes.store');

Route::delete('/supprimer-sportif/{sportif}', [UserController::class, 'supprimerSportif'])
    ->middleware(['auth', 'verified'])
    ->name('sportif.supprimer');

Route::get('/logs-connexion', [ConnectionLogController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('logs-connexion');

Route::get('/exo', [JavascriptController::class, 'javascriptPage'])
    ->name('exo');
