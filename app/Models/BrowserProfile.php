<?php

namespace App\Models;

use App\Enums\BrowserProfileStatus;
use App\Enums\InterestType;
use App\Networks\Coingecko\Models\CoingeckoAccount;
use App\Networks\Coinmarketcap\Models\CoinmarketcapAccount;
use App\Networks\Google\Models\GoogleAccount;
use App\Networks\Kick\Models\KickAccount;
use App\Networks\Linkedin\Models\LinkedinAccount;
use App\Networks\Rutube\Models\RutubeAccount;
use App\Networks\Telegram\Models\TelegramAccount;
use App\Networks\Tripadvisor\Models\TripadvisorAccount;
use App\Networks\Trustpilot\Models\TrustpilotAccount;
use App\Networks\Twitch\Models\TwitchAccount;
use App\Networks\Twitter\Models\TwitterAccount;
use App\Networks\Vkontakte\Models\VkontakteAccount;
use App\Networks\Yappy\Models\YappyAccount;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class BrowserProfile extends Model
{
    use HasFactory;

    public $fillable = [
        'path',
        'interest_type',
        'status',
    ];

    protected $casts = [
        'interest_type' => InterestType::class,
        'status' => BrowserProfileStatus::class,
    ];

    protected $attributes = [
        'status' => BrowserProfileStatus::active,
    ];

    public function googleAccount(): HasOne
    {
        return $this->hasOne(GoogleAccount::class);
    }

    public function kickAccount(): HasOne
    {
        return $this->hasOne(KickAccount::class);
    }

    public function yappyAccount(): HasOne
    {
        return $this->hasOne(YappyAccount::class);
    }

    public function trustpilotAccount(): HasOne
    {
        return $this->hasOne(TrustpilotAccount::class);
    }

    public function twitchAccount(): HasOne
    {
        return $this->hasOne(TwitchAccount::class);
    }

    public function telegramAccount(): HasOne
    {
        return $this->hasOne(TelegramAccount::class);
    }

    public function twitterAccount(): HasOne
    {
        return $this->hasOne(TwitterAccount::class);
    }

    public function linkedinAccount(): HasOne
    {
        return $this->hasOne(LinkedinAccount::class);
    }

    public function vkontakteAccount(): HasOne
    {
        return $this->hasOne(VkontakteAccount::class);
    }

    public function coinmarketcapAccount(): HasOne
    {
        return $this->hasOne(CoinmarketcapAccount::class);
    }

    public function coingeckoAccount(): HasOne
    {
        return $this->hasOne(CoingeckoAccount::class);
    }

    public function rutubeAccount(): HasOne
    {
        return $this->hasOne(RutubeAccount::class);
    }

    public function tripadvisorAccount(): HasOne
    {
        return $this->hasOne(TripadvisorAccount::class);
    }
}
