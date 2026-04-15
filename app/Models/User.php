<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Hash;
use App\Models\Role;
use App\Models\Programme;
use App\Models\Adresse;


class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'users';
    protected $primaryKey = 'id';
    protected $fillable = ['password', 'name', 'numero_de_telephone', 'prenom', 'email', 'adresse_id', 'role_id', 'coach_id'];
    protected $hidden = ['password', 'remember_token'];

    public $timestamps = true;

    // Mutator pour hacher automatiquement le mot de passe
    public function setPasswordAttribute($value)
    {
        $this->attributes['password'] = Hash::make($value);
    }

    // Relation avec le rôle
    public function role()
    {
        return $this->belongsTo(Role::class, 'role_id');
    }

    // Un sportif appartient à un coach
    public function coach()
    {
        return $this->belongsTo(User::class, 'coach_id');
    }

    // Un coach a plusieurs sportifs
    public function sportifs()
    {
        return $this->hasMany(User::class, 'coach_id');
    }

    // ← AJOUTER CETTE RELATION
    // Un user a plusieurs programmes
    public function programmes()
    {
        return $this->belongsToMany(Programme::class, 'programme_user', 'user_id', 'programme_id')
            ->withTimestamps();
    }

    public function adresse()
    {
        return $this->belongsTo(Adresse::class, 'adresse_id');
    }

}
