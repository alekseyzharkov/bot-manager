<?php

namespace App\Networks\Coingecko\Managers\ActionErrors;

use App\Networks\Coingecko\Enums\CoingeckoError;

class CoingeckoActionErrorHandler extends CoingeckoErrorHandler
{
    public function handleError(): void
    {
        switch ($this->coingeckoError) {
            case CoingeckoError::registrationFailed:
                $this->accountBan($this->coingeckoError);
                break;

            case CoingeckoError::googleAccountBanned:
            case CoingeckoError::googleCheckpointPassFailed:
                $this->googleAccountBan($this->coingeckoError);
                break;

            case CoingeckoError::googleAuthPageLoadFailed:
            case CoingeckoError::connectionClosed:
            case CoingeckoError::googleClosedConnection:
                $this->changeAccount($this->coingeckoError);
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
