<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Programme extends Model
{
    protected $table = 'programme'; // correspond à ta migration
    protected $primaryKey = 'id';
    protected $fillable = [
        'titre',
        'date_debut',
        'date_fin',
    ];
    public $timestamps = true;

    public function exercices()
    {
        return $this->belongsToMany(Exercice::class, 'exercices_programme', 'programme_id', 'exercices_id')
            ->withPivot('duree');
    }
}
