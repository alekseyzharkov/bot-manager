<?php

namespace App\Managers\Actions;

use App\Enums\ActionType;
use App\Networks\Coingecko\Traits\CoingeckoActionDrivers;
use App\Networks\Coinmarketcap\Traits\CoinmarketcapActionDrivers;
use App\Networks\Google\Traits\GoogleActionDrivers;
use App\Networks\GooglePlay\Traits\GoogleplayActionDrivers;
use App\Networks\Kick\Traits\KickActionDrivers;
use App\Networks\Linkedin\Traits\LinkedinActionDrivers;
use App\Networks\Rutube\Traits\RutubeActionDrivers;
use App\Networks\Telegram\Traits\TelegramActionDrivers;
use App\Networks\Tripadvisor\Traits\TripadvisorActionDrivers;
use App\Networks\Trustpilot\Traits\TrustpilotActionDrivers;
use App\Networks\Twitch\Traits\TwitchActionDrivers;
use App\Networks\Twitter\Traits\TwitterActionDrivers;
use App\Networks\Vkontakte\Traits\VkontakteActionDrivers;
use App\Networks\Yappy\Traits\YappyActionDrivers;
use App\Networks\Youtube\Traits\YoutubeActionDrivers;
use App\Traits\AndroidActionDrivers;
use Illuminate\Support\Manager;

class ActionTypeManager extends Manager
{
    use KickActionDrivers;
    use GoogleActionDrivers;
    use YappyActionDrivers;
    use YoutubeActionDrivers;
    use TrustpilotActionDrivers;
    use TwitchActionDrivers;
    use TelegramActionDrivers;
    use TwitterActionDrivers;
    use LinkedinActionDrivers;
    use VkontakteActionDrivers;
    use CoinmarketcapActionDrivers;
    use GoogleplayActionDrivers;
    use AndroidActionDrivers;
    use CoingeckoActionDrivers;
    use RutubeActionDrivers;
    use TripadvisorActionDrivers;

    protected ActionType $actionType;

    public function setActionType(ActionType $actionType): self
    {
        $this->actionType = $actionType;

        return $this;
    }

    public function getDefaultDriver(): string
    {
        return $this->actionType->value;
    }
}
