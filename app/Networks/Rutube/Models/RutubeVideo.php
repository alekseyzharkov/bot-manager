<?php

namespace App\Networks\Rutube\Models;

use App\Models\Promotable;

class RutubeVideo extends Promotable
{
    public $fillable = [
        'rutube_video_id',
    ];
}
