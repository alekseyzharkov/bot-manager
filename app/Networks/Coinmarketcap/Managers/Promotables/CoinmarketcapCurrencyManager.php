<?php

namespace App\Networks\Coinmarketcap\Managers\Promotables;

use App\Managers\Contracts\PromotableManagerContract;
use App\Models\Promotable;
use App\Networks\Coinmarketcap\Models\CoinmarketcapCurrency;
use Clickadilla\LaravelSocialProvider\UrlParsers\Coinmarketcap\CoinmarketcapCurrencyParser;

class CoinmarketcapCurrencyManager implements PromotableManagerContract
{
    protected string $coinmarketcapCurrencyName;

    public function __construct(
        protected readonly CoinmarketcapCurrencyParser $coinmarketcapCurrencyParser,
    ) {
    }

    public function getPromotable(string $url): Promotable
    {
        return $this->setUrl($url)->coinmarketcapCurrency();
    }

    protected function setUrl(string $url): self
    {
        $this->coinmarketcapCurrencyName = $this->coinmarketcapCurrencyParser->parseUrl($url);

        return $this;
    }

    protected function coinmarketcapCurrency(): CoinmarketcapCurrency
    {
        $currency = CoinmarketcapCurrency::where(['name' => $this->coinmarketcapCurrencyName])->first();
        if ($currency) {
            return $currency;
        }

        $currency = new CoinmarketcapCurrency();
        $currency->name = $this->coinmarketcapCurrencyName;
        $currency->save();

        return $currency;
    }
}
