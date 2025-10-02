<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Exercices extends Model
{
    use HasFactory;

    // Nom explicite de la table
    protected $table = 'exercices';

    // Champs autorisés pour create() / update()
    protected $fillable = [
        'nom_programme',
        'nom_athlete',
        'duree',
        'date_debut',
        'date_fin',
        'type_exercice',
        'objectifs',
        'notes',
    ];
    use HasFactory;
}
