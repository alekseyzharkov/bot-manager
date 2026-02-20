<?php

namespace App\Networks\Coingecko\Managers\ActionErrors;

use App\Networks\Coingecko\Enums\CoingeckoError;

class CoingeckoWarmupActionErrorHandler extends CoingeckoErrorHandler
{
    public function handleError(): void
    {
        switch ($this->coingeckoError) {
            case CoingeckoError::registrationFailed:
                $this->accountBan($this->coingeckoError);
                break;

            case CoingeckoError::googleAccountBanned:
                $this->googleAccountBan($this->coingeckoError);
                break;

            default:
                break;
        }

        switch ($this->basError) {
            default:
                break;
        }

        parent::handleError();
    }
}
