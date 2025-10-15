<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Headers extends Model
{
        protected $fillable = [
        'titulo',
        'subtitulo',
        'image',
        'button_text',
          ];
}
