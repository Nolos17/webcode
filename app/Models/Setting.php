<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        // Información general
        'site_name',
        'site_web',
        'email',
        'phone',
        'address',

        // Identidad visual
        'logo',
        'favicon',
        'background_page',
        'primary_color',
        'secondary_color',

        // SEO y meta
        'meta_title',
        'meta_description',
        'meta_keywords',

        // Redes sociales
        'linkedin',
        'facebook',
        'twitter',
        'instagram',
        'telegram',

        // Scripts o configuraciones extra
        'custom_head_script',
        'custom_body_script',

        // Estado del sitio
        'is_maintenance',
        'maintenance_message',

        // Otros
        'locale',
        'copyright',
    ];
}
