<?php

use App\Http\Controllers\AdresseController;
use App\Http\Controllers\ExerciceController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WelcomeController;

Route::get('/', [WelcomeController::class, 'index']);

Route::get ('/ajout-addresse', [AdresseController::class, 'formAjoutAdresse']);
Route::post('/ajout-addresse', [AdresseController::class, 'ajoutAdresse']);

Route::get ('/ajout-exercice', [ExerciceController::class, 'formAjoutExercice']);
Route::post('/ajout-exercice', [ExerciceController::class, 'ajoutExercice']);