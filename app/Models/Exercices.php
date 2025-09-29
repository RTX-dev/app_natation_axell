<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Exercices extends Model
{
    protected $table = 'exercices';
    protected $primaryKey = 'id';
    public $fillable = ['nom', 'description'];
    public $timestamps = ['created_at', 'updated_at'];
}
