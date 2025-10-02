<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdressesPostales extends Model
{
    protected $table = 'adresse_postale';
    protected $primaryKey = 'id';
    protected $fillable = [ 'numero_de_rue', 'nom_de_voie', 'complement_adresse', 'code_postal', 'commune'];
    use HasFactory;
}