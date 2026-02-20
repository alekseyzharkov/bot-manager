<?php

namespace App\Models;

use App\Networks\Kick\Models\KickAccount;
use App\Networks\Rutube\Models\RutubeAccount;
use App\Networks\Twitch\Models\TwitchAccount;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Nickname extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'nickname',
        'password',
    ];

    public function kickAccount(): HasOne
    {
        return $this->hasOne(KickAccount::class);
    }

    public function twitchAccount(): HasOne
    {
        return $this->hasOne(TwitchAccount::class);
    }

    public function rutubeAccount(): HasOne
    {
        return $this->hasOne(RutubeAccount::class);
    }
}
