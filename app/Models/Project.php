<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
        'title',
        'industry',
        'summary',
        'modules',
        'stack',
        'is_featured',
    ];

    protected $casts = [
        'modules' => 'array',
        'stack' => 'array',
        'is_featured' => 'boolean',
    ];
}
