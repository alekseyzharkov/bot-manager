<?php

namespace App\Networks\Rutube\Models;

use App\Models\Promotable;

class RutubeChannel extends Promotable
{
    public $fillable = [
        'rutube_channel_id',
    ];
}
