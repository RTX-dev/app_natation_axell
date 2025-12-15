<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Exercice extends Model
{
    use HasFactory;

    // Champs autorisés pour create() / update()
    protected $fillable = [
        'nom_exercice',
        'duree',
        'type_exercice',
        'objectifs',
        'notes',
        'description',
    ];

    public function programmes()
    {
        return $this->belongsToMany(
            Programme::class,
            'exercice_programme',
            'exercice_id',
            'programme_id'
        )->withPivot('duree');
    }
}
