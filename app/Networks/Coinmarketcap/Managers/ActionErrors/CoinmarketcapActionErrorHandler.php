<?php

namespace App\Networks\Coinmarketcap\Managers\ActionErrors;

use App\Enums\OrderCancelReason;
use App\Networks\Coinmarketcap\Enums\Enums\CoinmarketcapError;

class CoinmarketcapActionErrorHandler extends CoinmarketcapErrorHandler
{
    public function handleError(): void
    {
        switch ($this->coinmarketcapError) {
            case CoinmarketcapError::registrationFailed:
                $this->accountBan($this->coinmarketcapError);
                break;

            case CoinmarketcapError::googleAccountBanned:
            case CoinmarketcapError::googleCheckpointPassFailed:
                $this->googleAccountBan($this->coinmarketcapError);
                break;

            case CoinmarketcapError::connectionClosed:
            case CoinmarketcapError::subscriptionFailed:
            case CoinmarketcapError::googleClosedConnection:
                $this->changeAccount($this->coinmarketcapError);
                break;

            case CoinmarketcapError::pageNotFound:
                $this->orderCancel($this->coinmarketcapError, OrderCancelReason::badPromotable);
                break;

            case CoinmarketcapError::noVoteBanner:
            case CoinmarketcapError::noFollowButton:
            case CoinmarketcapError::commentFailed:
                $this->pauseOrderWithErrorStatus($this->coinmarketcapError);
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
