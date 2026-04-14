<?php
use App\Http\Controllers\ExerciceProgrammeController;
use App\Http\Controllers\ExerciceController;
use Illuminate\Support\Facades\Route;

//crée une route api qui qui permet d’indiquer que l’exercice du programme à été terminer
Route::post('/exercice-terminer', [ExerciceController::class, 'exerciceTerminer']);

Route::post('Apiadresse', [JavascriptController::class, 'Apiadrese']);


