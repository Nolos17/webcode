<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeamMember extends Model
{
    //
        protected $fillable = [
        'name',
        'role',
        'image',
        'twitter_url',
        'facebook_url',
        'linkedin_url',
    ];
}
