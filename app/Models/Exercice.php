<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Exercice extends Model
{
    use HasFactory;
    // Nom explicite de la table
    protected $table = 'exercice';
    // Champs autorisés pour create() / update()
    protected $fillable = [
        'nom_exercice',
        'description'
    ];
    use HasFactory;

    public function programmes()
    {
        return $this->belongsToMany(Programme::class);
    }
}
