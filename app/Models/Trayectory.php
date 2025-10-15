<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Trayectory extends Model
{
        protected $fillable = [
            'year',
            'title',
            'description',
            'image',
            'inverted',
            'order',
    ];
}
