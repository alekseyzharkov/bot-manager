<?php

namespace App\Networks\Coingecko\Managers\ActionErrors;

use App\Enums\BasError;
use App\Networks\Coingecko\Enums\CoingeckoError;

class CoingeckoRegistrationErrorHandler extends CoingeckoErrorHandler
{
    public function handleError(): void
    {
        switch ($this->coingeckoError) {
            case CoingeckoError::registrationFailed:
                $this->registrationFailed($this->coingeckoError);
                break;

            case CoingeckoError::googleAccountBanned:
                $this->googleAccountBan($this->coingeckoError);
                break;

            default:
                break;
        }

        switch ($this->basError) {
            case BasError::pageLoadFailed:
                $this->registrationFailed($this->basError);
                break;

            default:
                break;
        }

        parent::handleError();
    }
}
