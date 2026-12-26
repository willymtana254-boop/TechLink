<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StatusHistory extends Model
{
    protected $fillable = [
        'from_status',
        'to_status',
        'assigned_to',
        'changed_by',
    ];
}
