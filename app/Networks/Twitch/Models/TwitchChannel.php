<?php

namespace App\Networks\Twitch\Models;

use App\Models\Promotable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TwitchChannel extends Promotable
{
    use HasFactory;

    public $fillable = [
        'twitch_channel_id',
    ];
}
