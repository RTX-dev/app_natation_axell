<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Programme extends Model
{
    protected $table = 'programmes'; // correspond à ta migration
    protected $primaryKey = 'id';
    protected $fillable = [
        'titre',
        'date_debut',
        'date_fin',
    ];
    public $timestamps = true;

    public function exercices()
    {
        return $this->belongsToMany(Exercice::class, 'exercice_programme', 'programme_id', 'exercice_id')
            ->withPivot('duree');
    }
}
