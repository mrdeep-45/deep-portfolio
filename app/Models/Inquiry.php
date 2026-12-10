<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inquiry extends Model
{
    protected $fillable = [
        'name', 'email', 'phone', 'project_type', 'budget', 'message', 'ip_address',
    ];

    protected $casts = ['read_at' => 'datetime'];
}
