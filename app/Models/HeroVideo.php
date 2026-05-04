<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HeroVideo extends Model
{
    protected $fillable = [
        'title',
        'video',
        'youtube_link',
        'active',
    ];
}
