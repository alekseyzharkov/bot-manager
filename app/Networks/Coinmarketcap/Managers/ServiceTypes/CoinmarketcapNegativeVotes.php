<?php

namespace App\Networks\Coinmarketcap\Managers\ServiceTypes;

class CoinmarketcapNegativeVotes extends CoinmarketcapServiceTypeManager
{
    protected function shouldVoteNegative(): bool
    {
        return true;
    }
}
