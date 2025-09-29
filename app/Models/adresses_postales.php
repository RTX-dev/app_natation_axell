<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class adresses_postales extends Model
{
    protected $table = 'adresses_postales';
    protected $primaryKey = 'id';
    protected $fillable = [ 'adressespostales_id', 'numero_de_rue', 'nom_de_voie', 'complement_dadresse', 'code_postal', 'commune'];
}