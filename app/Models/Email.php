<?php

namespace App\Models;

use App\Enums\EmailStatus;
use App\Networks\Google\Models\GoogleAccount;
use App\Networks\Kick\Models\KickAccount;
use App\Networks\Rutube\Models\RutubeAccount;
use App\Networks\Trustpilot\Models\TrustpilotAccount;
use App\Networks\Twitch\Models\TwitchAccount;
use App\Networks\Twitter\Models\TwitterAccount;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Email extends Model
{
    use HasFactory;

    protected $fillable = [
        'email',
        'status',
        'password',
    ];

    protected $casts = [
        'status' => EmailStatus::class,
    ];

    protected $attributes = [
        'status' => EmailStatus::active,
    ];

    public function kickAccount(): HasOne
    {
        return $this->hasOne(KickAccount::class);
    }

    public function googleAccount(): HasOne
    {
        return $this->hasOne(GoogleAccount::class);
    }

    public function trustpilotAccount(): HasOne
    {
        return $this->hasOne(TrustpilotAccount::class);
    }

    public function twitchAccount(): HasOne
    {
        return $this->hasOne(TwitchAccount::class);
    }

    public function rutubeAccount(): HasOne
    {
        return $this->hasOne(RutubeAccount::class);
    }

    public function twitterAccount(): HasOne
    {
        return $this->hasOne(TwitterAccount::class);
    }
}
