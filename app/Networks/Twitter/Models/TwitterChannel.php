<?php

namespace App\Networks\Twitter\Models;

use App\Models\Promotable;

class TwitterChannel extends Promotable
{
    public $fillable = [
        'twitter_channel_id',
    ];
}
