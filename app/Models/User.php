<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Testing\Fluent\Concerns\Has;


class User extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'id';
    protected $fillable = ['mot_de_passe', 'name', 'numero_de_telephone', 'prenom', 'email', 'adresse_id', 'role_id'];
    public $timestamps = ['created_at', 'updated_at'];
    use HasFactory;
}
