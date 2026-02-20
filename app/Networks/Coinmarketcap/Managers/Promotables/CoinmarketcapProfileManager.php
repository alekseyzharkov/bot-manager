<?php

namespace App\Networks\Coinmarketcap\Managers\Promotables;

use App\Managers\Contracts\PromotableManagerContract;
use App\Models\Promotable;
use App\Networks\Coinmarketcap\Models\CoinmarketcapProfile;
use Clickadilla\LaravelSocialProvider\UrlParsers\Coinmarketcap\CoinmarketcapProfileParser;

class CoinmarketcapProfileManager implements PromotableManagerContract
{
    protected string $coinmarketcapProfileId;

    public function __construct(
        protected readonly CoinmarketcapProfileParser $coinmarketcapProfileParser,
    ) {
    }

    public function getPromotable(string $url): Promotable
    {
        return $this->setUrl($url)->coinmarketcapProfile();
    }

    protected function setUrl(string $url): self
    {
        $this->coinmarketcapProfileId = $this->coinmarketcapProfileParser->parseUrl($url);

        return $this;
    }

    protected function coinmarketcapProfile(): CoinmarketcapProfile
    {
        $post = CoinmarketcapProfile::where(['coinmarketcap_profile_id' => $this->coinmarketcapProfileId])->first();
        if ($post) {
            return $post;
        }

        $post = new CoinmarketcapProfile();
        $post->coinmarketcap_profile_id = $this->coinmarketcapProfileId;
        $post->save();

        return $post;
    }
}
