<?php

namespace App\Managers\Promotables;

use App\Enums\ServiceType;
use App\Managers\Contracts\PromotableManagerContract;
use App\Models\Service;
use App\Networks\Coingecko\Traits\CoingeckoPromotableDrivers;
use App\Networks\Coinmarketcap\Traits\CoinmarketcapPromotableDrivers;
use App\Networks\GooglePlay\Traits\GoogleplayPromotableDrivers;
use App\Networks\Kick\Traits\KickPromotableDrivers;
use App\Networks\Linkedin\Traits\LinkedinPromotableDrivers;
use App\Networks\Rutube\Traits\RutubePromotableDrivers;
use App\Networks\Telegram\Traits\TelegramPromotableDrivers;
use App\Networks\Tripadvisor\Traits\TripadvisorPromotableDrivers;
use App\Networks\Trustpilot\Traits\TrustpilotPromotableDrivers;
use App\Networks\Twitch\Traits\TwitchPromotableDrivers;
use App\Networks\Twitter\Traits\TwitterPromotableDrivers;
use App\Networks\Vkontakte\Traits\VkontaktePromotableDrivers;
use App\Networks\Yappy\Traits\YappyPromotableDrivers;
use App\Networks\Youtube\Traits\YoutubePromotableDrivers;
use Illuminate\Support\Manager;

class PromotableManager extends Manager
{
    use YoutubePromotableDrivers;
    use KickPromotableDrivers;
    use YappyPromotableDrivers;
    use TrustpilotPromotableDrivers;
    use TwitchPromotableDrivers;
    use TelegramPromotableDrivers;
    use TwitterPromotableDrivers;
    use LinkedinPromotableDrivers;
    use CoinmarketcapPromotableDrivers;
    use GoogleplayPromotableDrivers;
    use CoingeckoPromotableDrivers;
    use VkontaktePromotableDrivers;
    use RutubePromotableDrivers;
    use TripadvisorPromotableDrivers;

    private Service $service;

    public function setService(Service $service): self
    {
        $this->service = $service;

        return $this;
    }

    public function getDefaultDriver(): string
    {
        return $this->serviceType()->promotableType();
    }

    protected function createNoPromotableDriver(): PromotableManagerContract
    {
        return app(NoPromotableManager::class);
    }

    private function serviceType(): ServiceType
    {
        return $this->service->type;
    }
}
