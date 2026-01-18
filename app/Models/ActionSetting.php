<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActionSetting extends Model
{
    protected $fillable = [
        'action_name',
        'button_label',
    ];
}
