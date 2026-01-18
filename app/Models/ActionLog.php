<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActionLog extends Model
{
    protected $fillable = [
        'performed_at',
    ];

    protected $casts = [
        'performed_at' => 'datetime',
    ];
}
