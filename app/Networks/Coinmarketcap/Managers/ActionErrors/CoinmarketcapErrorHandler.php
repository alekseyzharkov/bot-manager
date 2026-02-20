<?php

namespace App\Networks\Coinmarketcap\Managers\ActionErrors;

use App\Managers\DefaultErrorHandler;
use App\Models\WorkerJobError;
use App\Networks\Coinmarketcap\Enums\Enums\CoinmarketcapError;

class CoinmarketcapErrorHandler extends DefaultErrorHandler
{
    protected ?CoinmarketcapError $coinmarketcapError;

    public function __construct(WorkerJobError $error)
    {
        parent::__construct($error);

        $this->coinmarketcapError = CoinmarketcapError::tryFrom($this->error->error_message);
    }
}
