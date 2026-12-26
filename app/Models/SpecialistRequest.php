<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SpecialistRequest extends Model
{
    protected $fillable = ['role', 'name', 'contact', 'need'];
}
