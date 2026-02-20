<?php

namespace App\Networks\Coinmarketcap\Managers\Actions;

use App\Managers\Actions\DefaultActionTypeManager;
use App\Networks\Coinmarketcap\Managers\ActionErrors\CoinmarketcapActionErrorHandler;

class CoinmarketcapActionManager extends DefaultActionTypeManager
{
    protected const MAX_CONCURRENT_JOBS_QUANTITY = 100;
    protected const ERROR_HANDLE_MANAGER = CoinmarketcapActionErrorHandler::class;
}
