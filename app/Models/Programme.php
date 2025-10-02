<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Programme extends Model
{
    protected $table = 'exercices';
    protected $primaryKey = 'id';
    public $fillable = [
        'nom_programme',
        'nom_athlete',
        'duree',
        'date_debut',
        'date_fin',
        'type_exercice',
        'objectifs',
        'notes'
    ];
    public $timestamps = true;
}
