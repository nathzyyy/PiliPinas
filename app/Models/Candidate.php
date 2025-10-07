<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Candidate extends Model
{
     use HasFactory;
    protected $fillable = [
        'name',
        'position',
        'party',
        'age',
        'education',
        'experience',
        'platform',
        'achievements',
        'image',
    ];

    protected $casts = [
        'platform' => 'array',
        'achievements' => 'array',
    ];
}
