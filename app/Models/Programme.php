<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Programme extends Model
{
    use HasFactory;

    protected $table = 'programmes';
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

    // ← AJOUTER CETTE RELATION
    // Un programme peut être assigné à plusieurs users
    public function users()
    {
        return $this->belongsToMany(User::class, 'programme_user', 'programme_id', 'user_id')
                    ->withTimestamps();
    }
}