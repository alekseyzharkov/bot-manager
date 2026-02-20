<?php

namespace App\Networks\Twitter\Models;

use App\Models\Promotable;

class TwitterSpace extends Promotable
{
    public $fillable = [
        'twitter_space_id',
    ];
}
