<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Testing\Fluent\Concerns\Has;

class Programme extends Model
{
    use HasFactory;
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
