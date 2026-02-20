<?php

namespace App\Networks\Coinmarketcap\Managers\ActionErrors;

use App\Networks\Coinmarketcap\Enums\Enums\CoinmarketcapError;

class CoinmarketcapWarmupActionErrorHandler extends CoinmarketcapErrorHandler
{
    public function handleError(): void
    {
        switch ($this->coinmarketcapError) {
            case CoinmarketcapError::registrationFailed:
                $this->accountBan($this->coinmarketcapError);
                break;

            case CoinmarketcapError::googleAccountBanned:
                $this->googleAccountBan($this->coinmarketcapError);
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
