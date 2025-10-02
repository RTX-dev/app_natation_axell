<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Utilisateurs extends Model
{
    protected $table = 'utilisateurs';
    protected $primaryKey = 'id';
    protected $fillable = ['mot_de_passe', 'nom', 'numero_de_telephone', 'prenom', 'email', 'addressepostale_id', 'role_id'];
    public $timestamps = ['created_at', 'updated_at'];
}
