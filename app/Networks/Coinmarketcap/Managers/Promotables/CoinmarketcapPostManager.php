<?php

namespace App\Networks\Coinmarketcap\Managers\Promotables;

use App\Managers\Contracts\PromotableManagerContract;
use App\Models\Promotable;
use App\Networks\Coinmarketcap\Models\CoinmarketcapPost;
use Clickadilla\LaravelSocialProvider\UrlParsers\Coinmarketcap\CoinmarketcapPostParser;

class CoinmarketcapPostManager implements PromotableManagerContract
{
    protected string $coinmarketcapPostId;

    public function __construct(
        protected readonly CoinmarketcapPostParser $coinmarketcapPostParser,
    ) {
    }

    public function getPromotable(string $url): Promotable
    {
        return $this->setUrl($url)->coinmarketcapPost();
    }

    protected function setUrl(string $url): self
    {
        $this->coinmarketcapPostId = $this->coinmarketcapPostParser->parseUrl($url);

        return $this;
    }

    protected function coinmarketcapPost(): CoinmarketcapPost
    {
        $post = CoinmarketcapPost::where(['coinmarketcap_post_id' => $this->coinmarketcapPostId])->first();
        if ($post) {
            return $post;
        }

        $post = new CoinmarketcapPost();
        $post->coinmarketcap_post_id = $this->coinmarketcapPostId;
        $post->save();

        return $post;
    }
}
