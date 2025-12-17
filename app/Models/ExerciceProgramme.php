<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExerciceProgramme extends Model
{
    use HasFactory;

    protected $fillable = [
        'exercice_id',
        'programme_id',
        'ordre',
        'duree_proposee',
        'heure_debut',
        'duree_effectuee',
    ];

    //rajouter les relation belong
    public function exercice()
    {
        return $this->belongsTo(Exercice::class);
    }
    public function programme()
    {
        return $this->belongsTo(Programme::class);
    }
}
