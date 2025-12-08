<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Testing\Fluent\Concerns\Has;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable

{
    protected $table = 'users';
    protected $primaryKey = 'id';
    protected $fillable = ['password', 'name', 'numero_de_telephone', 'prenom', 'email', 'adresse_id', 'role_id'];
    public $timestamps = ['created_at', 'updated_at'];
    use HasFactory;
}
