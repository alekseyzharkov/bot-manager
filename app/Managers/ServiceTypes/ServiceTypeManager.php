<?php

namespace App\Managers\ServiceTypes;

use App\Models\Service;
use App\Networks\Coingecko\Traits\CoingeckoServiceDrivers;
use App\Networks\Coinmarketcap\Traits\CoinmarketcapServiceDrivers;
use App\Networks\GooglePlay\Traits\GoogleplayServiceDrivers;
use App\Networks\Kick\Traits\KickServiceDrivers;
use App\Networks\Linkedin\Traits\LinkedinServiceDrivers;
use App\Networks\Rutube\Traits\RutubeServiceDrivers;
use App\Networks\Telegram\Traits\TelegramServiceDrivers;
use App\Networks\Tripadvisor\Traits\TripadvisorServiceDrivers;
use App\Networks\Trustpilot\Traits\TrustpilotServiceDrivers;
use App\Networks\Twitch\Traits\TwitchServiceDrivers;
use App\Networks\Twitter\Traits\TwitterServiceDrivers;
use App\Networks\Vkontakte\Traits\VkontakteServiceDrivers;
use App\Networks\Yappy\Traits\YappyServiceDrivers;
use App\Networks\Youtube\Traits\YoutubeCategorisedCommentDrivers;
use App\Networks\Youtube\Traits\YoutubeServiceDrivers;
use Illuminate\Support\Manager;

class ServiceTypeManager extends Manager
{
    use CoinmarketcapServiceDrivers;
    use KickServiceDrivers;
    use LinkedinServiceDrivers;
    use TrustpilotServiceDrivers;
    use TelegramServiceDrivers;
    use TwitchServiceDrivers;
    use TwitterServiceDrivers;
    use YappyServiceDrivers;
    use YoutubeServiceDrivers;
    use YoutubeCategorisedCommentDrivers;
    use GoogleplayServiceDrivers;
    use CoingeckoServiceDrivers;
    use VkontakteServiceDrivers;
    use RutubeServiceDrivers;
    use TripadvisorServiceDrivers;

    private Service $service;

    public function setService(Service $service): self
    {
        $this->service = $service;

        return $this;
    }

    public function getDefaultDriver(): string
    {
        return $this->service->type->value;
    }
}
