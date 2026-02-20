<?php

namespace App\Networks\Coingecko\Managers\ActionErrors;

use App\Managers\DefaultErrorHandler;
use App\Models\WorkerJobError;
use App\Networks\Coingecko\Enums\CoingeckoError;

class CoingeckoErrorHandler extends DefaultErrorHandler
{
    protected ?CoingeckoError $coingeckoError;

    public function __construct(WorkerJobError $error)
    {
        parent::__construct($error);

        $this->coingeckoError = CoingeckoError::tryFrom($this->error->error_message);
    }
}
