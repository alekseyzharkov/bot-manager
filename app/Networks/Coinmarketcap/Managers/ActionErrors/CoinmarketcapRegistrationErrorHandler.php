<?php

namespace App\Networks\Coinmarketcap\Managers\ActionErrors;

use App\Enums\BasError;
use App\Networks\Coinmarketcap\Enums\Enums\CoinmarketcapError;

class CoinmarketcapRegistrationErrorHandler extends CoinmarketcapErrorHandler
{
    public function handleError(): void
    {
        switch ($this->coinmarketcapError) {
            case CoinmarketcapError::registrationFailed:
                $this->registrationFailed($this->coinmarketcapError);
                break;

            case CoinmarketcapError::googleAccountBanned:
                $this->googleAccountBan($this->coinmarketcapError);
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
