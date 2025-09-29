<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Programme extends Model
{
    protected $table = 'programme';
    protected $primaryKey = 'id';
    protected $fillable = ['date_debut', 'date_fin', 'titre'];
    public $timestamps = ['created_at', 'updated_at'];
}
