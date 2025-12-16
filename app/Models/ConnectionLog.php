<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ConnectionLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'ip_address',
        'user_agent',
        'connected_at'
    ];

    protected $casts = [
        'connected_at' => 'datetime'
    ];

    // Relation : un log appartient à un user
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}