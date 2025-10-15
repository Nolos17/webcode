<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    protected $fillable = [
        'slug',
        'name',
        'enabled',
    ];

    protected $casts = [
        'enabled' => 'boolean',
    ];
}