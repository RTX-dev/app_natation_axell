<?php

use App\Http\Controllers\AdresseController;
use App\Http\Controllers\ExerciceController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WelcomeController;
use App\Http\Controllers\ProgrammeController;
use App\Http\Controllers\UtilisateurController;
use Dflydev\DotAccessData\Util;

Route::get('/', [WelcomeController::class, 'index']);

Route::get('/ajout-adresse', [AdresseController::class, 'formAjoutAdresse'])
    ->name('adresses.create');
Route::post('/ajout-adresse', [AdresseController::class, 'ajoutAdresse'])
    ->name('adresses.store');

Route::get ('/ajout-exercice', [ExerciceController::class, 'formAjoutExercice']);
Route::post('/ajout-exercice', [ExerciceController::class, 'ajoutExercice']);

Route::get('/ajout-programme',[ProgrammeController::class, 'formAjoutProgramme']);
Route::post('/ajout-programme', [ProgrammeController::class, 'ajoutProgramme']);

Route::get('/modifier-programme/{id}',[ProgrammeController::class, 'formModifierProgramme']);
Route::post('/modifier-programme',[ProgrammeController::class, 'ModifierProgramme']);

Route::get('/utilisateur-programme',[UtilisateurController::class, 'formUtilisateurProgramme']);
Route::post('/utilisateur-programme',[UtilisateurController::class, 'ajoutUtilisateurProgramme']);