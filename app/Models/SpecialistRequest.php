<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SpecialistRequest extends Model
{
    public const TRANSITIONS = [
        'new' => ['assigned', 'cancelled'],
        'assigned' => ['in_progress', 'cancelled'],
        'in_progress' => ['completed', 'cancelled'],
        'completed' => [],
        'cancelled' => [],
    ];

    protected $fillable = [
        'role',
        'name',
        'contact',
        'need',
        'status',
        'assigned_to',
        'idempotency_key',
    ];

    protected $attributes = [
        'status' => 'new',
    ];

    public function histories()
    {
        return $this->hasMany(StatusHistory::class)->oldest('id');
    }
}
