<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use HasFactory;

    protected $table = 'users';
    protected $primaryKey = 'id';
    protected $fillable = ['password', 'name', 'numero_de_telephone', 'prenom', 'email', 'adresse_id', 'role_id', 'coatch_id'];
    public $timestamps = true;

    // Relation avec le rôle
    public function role()
    {
        return $this->belongsTo(Role::class, 'role_id');
    }

    // Un sportif appartient à un coach
    public function coach()
    {
        return $this->belongsTo(User::class, 'coatch_id');
    }

    // Un coach a plusieurs sportifs
    public function sportifs()
    {
        return $this->hasMany(User::class, 'coatch_id');
    }

    // ← AJOUTER CETTE RELATION
    // Un user a plusieurs programmes
    public function programmes()
    {
        return $this->belongsToMany(Programme::class, 'programme_user', 'user_id', 'programme_id')
                    ->withTimestamps();
    }
}