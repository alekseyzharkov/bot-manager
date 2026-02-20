<?php

namespace App\Networks\Coingecko\Managers\Actions;

use App\Managers\Actions\DefaultActionTypeManager;
use App\Networks\Coingecko\Managers\ActionErrors\CoingeckoActionErrorHandler;

class CoingeckoActionManager extends DefaultActionTypeManager
{
    protected const MAX_CONCURRENT_JOBS_QUANTITY = 50;
    protected const ERROR_HANDLE_MANAGER = CoingeckoActionErrorHandler::class;
}
