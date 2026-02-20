<?php

namespace App\Http\Resources\Api;

use App\Networks\Coingecko\Api\Resources\CoingeckoAccountResource;
use App\Networks\Coinmarketcap\Api\Resources\CoinmarketcapAccountResource;
use App\Networks\Google\Api\Resources\GoogleAccountResource;
use App\Networks\Kick\Api\Resources\KickAccountResource;
use App\Networks\Linkedin\Api\Resources\LinkedinAccountResource;
use App\Networks\Rutube\Api\Resources\RutubeAccountResource;
use App\Networks\Telegram\Api\Resources\TelegramAccountResource;
use App\Networks\Tripadvisor\Api\Resources\TripadvisorAccountResource;
use App\Networks\Trustpilot\Api\Resources\TrustpilotAccountResource;
use App\Networks\Twitch\Api\Resources\TwitchAccountResource;
use App\Networks\Twitter\Api\Resources\TwitterAccountResource;
use App\Networks\Vkontakte\Api\Resources\VkontakteAccountResource;
use App\Networks\Yappy\Api\Resources\YappyAccountResource;
use Illuminate\Http\Resources\Json\JsonResource;

class BrowserProfileResource extends JsonResource
{
    public function toArray($request)
    {
        $resource = [
            'id' => $this->resource->id,
            'path' => $this->resource->path,
            'interest_type' => $this->resource->interest_type?->value ?? '',
        ];

        if ($this->resource->googleAccount) {
            $resource['google_account'] = new GoogleAccountResource($this->resource->googleAccount);
        }
        if ($this->resource->kickAccount) {
            $resource['kick_account'] = new KickAccountResource($this->resource->kickAccount);
        }
        if ($this->resource->yappyAccount) {
            $resource['yappy_account'] = new YappyAccountResource($this->resource->yappyAccount);
        }
        if ($this->resource->trustpilotAccount) {
            $resource['trustpilot_account'] = new TrustpilotAccountResource($this->resource->trustpilotAccount);
        }
        if ($this->resource->twitchAccount) {
            $resource['twitch_account'] = new TwitchAccountResource($this->resource->twitchAccount);
        }
        if ($this->resource->telegramAccount) {
            $resource['telegram_account'] = new TelegramAccountResource($this->resource->telegramAccount);
        }
        if ($this->resource->twitterAccount) {
            $resource['twitter_account'] = new TwitterAccountResource($this->resource->twitterAccount);
        }
        if ($this->resource->linkedinAccount) {
            $resource['linkedin_account'] = new LinkedinAccountResource($this->resource->linkedinAccount);
        }
        if ($this->resource->vkontakteAccount) {
            $resource['vkontakte_account'] = new VkontakteAccountResource($this->resource->vkontakteAccount);
        }
        if ($this->resource->coinmarketcapAccount) {
            $resource['coinmarketcap_account']
                = new CoinmarketcapAccountResource($this->resource->coinmarketcapAccount);
        }
        if ($this->resource->coingeckoAccount) {
            $resource['coingecko_account'] = new CoingeckoAccountResource($this->resource->coingeckoAccount);
        }
        if ($this->resource->rutubeAccount) {
            $resource['rutube_account'] = new RutubeAccountResource($this->resource->rutubeAccount);
        }
        if ($this->resource->tripadvisorAccount) {
            $resource['tripadvisor_account'] = new TripadvisorAccountResource($this->resource->tripadvisorAccount);
        }

        return $resource;
    }
}
