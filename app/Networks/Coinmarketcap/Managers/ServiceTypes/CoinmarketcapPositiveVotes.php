<?php

namespace App\Networks\Coinmarketcap\Managers\ServiceTypes;

class CoinmarketcapPositiveVotes extends CoinmarketcapServiceTypeManager
{
    protected function shouldVotePositive(): bool
    {
        return true;
    }
}
