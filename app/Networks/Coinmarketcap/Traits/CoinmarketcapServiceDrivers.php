<?php

namespace App\Networks\Coinmarketcap\Traits;

use App\Managers\Contracts\ServiceTypeContract;
use App\Networks\Coinmarketcap\Managers\ServiceTypes\CoinmarketcapAddToWatchlist;
use App\Networks\Coinmarketcap\Managers\ServiceTypes\CoinmarketcapComments;
use App\Networks\Coinmarketcap\Managers\ServiceTypes\CoinmarketcapFollowers;
use App\Networks\Coinmarketcap\Managers\ServiceTypes\CoinmarketcapLikes;
use App\Networks\Coinmarketcap\Managers\ServiceTypes\CoinmarketcapNegativeVotes;
use App\Networks\Coinmarketcap\Managers\ServiceTypes\CoinmarketcapPositiveVotes;
use App\Networks\Coinmarketcap\Managers\ServiceTypes\CoinmarketcapReposts;

trait CoinmarketcapServiceDrivers
{
    protected function createCoinmarketcapAddToWatchlistDriver(): ServiceTypeContract
    {
        return app(CoinmarketcapAddToWatchlist::class);
    }

    protected function createCoinmarketcapLikesDriver(): ServiceTypeContract
    {
        return app(CoinmarketcapLikes::class);
    }

    protected function createCoinmarketcapRepostsDriver(): ServiceTypeContract
    {
        return app(CoinmarketcapReposts::class);
    }

    protected function createCoinmarketcapCommentsDriver(): ServiceTypeContract
    {
        return app(CoinmarketcapComments::class);
    }

    protected function createCoinmarketcapFollowersDriver(): ServiceTypeContract
    {
        return app(CoinmarketcapFollowers::class);
    }

    protected function createCoinmarketcapPositiveVotesDriver(): ServiceTypeContract
    {
        return app(CoinmarketcapPositiveVotes::class);
    }

    protected function createCoinmarketcapNegativeVotesDriver(): ServiceTypeContract
    {
        return app(CoinmarketcapNegativeVotes::class);
    }
}
