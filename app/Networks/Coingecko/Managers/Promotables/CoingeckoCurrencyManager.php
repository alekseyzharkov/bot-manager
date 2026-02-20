<?php

namespace App\Networks\Coingecko\Managers\Promotables;

use App\Managers\Contracts\PromotableManagerContract;
use App\Models\Promotable;
use App\Networks\Coingecko\Models\CoingeckoCurrency;
use Clickadilla\LaravelSocialProvider\UrlParsers\CoinGecko\CoinGeckoCurrencyParser;

class CoingeckoCurrencyManager implements PromotableManagerContract
{
    protected string $coingeckoCurrencyName;

    public function __construct(
        protected readonly CoinGeckoCurrencyParser $coinGeckoCurrencyParser,
    ) {
    }

    public function getPromotable(string $url): Promotable
    {
        return $this->setUrl($url)->coingeckoCurrency();
    }

    protected function setUrl(string $url): self
    {
        $this->coingeckoCurrencyName = $this->coinGeckoCurrencyParser->parseUrl($url);

        return $this;
    }

    protected function coingeckoCurrency(): CoingeckoCurrency
    {
        $currency = CoingeckoCurrency::where(['name' => $this->coingeckoCurrencyName])->first();
        if ($currency) {
            return $currency;
        }

        $currency = new CoingeckoCurrency();
        $currency->name = $this->coingeckoCurrencyName;
        $currency->save();

        return $currency;
    }
}
