<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Adresse extends Model
{
    protected $table = 'adresses';
    protected $primaryKey = 'id';
    protected $fillable = [ 'numero_rue', 'nom_voie', 'complement_adresse', 'code_postal', 'commune', 'latitude', 'longitude'];
    use HasFactory;
}
