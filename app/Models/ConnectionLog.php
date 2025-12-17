<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ConnectionLog extends Model
{
use hasFactory;

    protected $table = 'connection_logs';

    protected $fillable = [
        'user_id',
        'ip_address',
        'login_time',
        'logout_time',
        'status',
    ];

    

}