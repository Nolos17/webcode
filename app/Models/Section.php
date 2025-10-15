<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Section extends Model
{
    protected $fillable = [
        'slug',
        'title',
        'description',
        'menu_label',
        'order',
        'enabled',
        'show_in_navbar',
        'background_image',
    ];

    protected $casts = [
        'enabled' => 'boolean',
        'show_in_navbar' => 'boolean',
        'order' => 'integer',
    ];
}
