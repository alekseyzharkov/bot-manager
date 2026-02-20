<?php

namespace App\Networks\Twitch\Managers\ActionErrors;

use App\Enums\OrderCancelReason;
use App\Networks\Twitch\Enums\TwitchError;
use App\Networks\Twitch\Jobs\PauseTwitchCommentsOrderJob;

class TwitchActionErrorHandler extends TwitchErrorHandler
{
    public function handleError(): void
    {
        switch ($this->twitchError) {
            case TwitchError::emailReceiveFailed:
                $this->setEmailInactive($this->twitchError);
                $this->accountBan($this->twitchError);
                break;

            case TwitchError::rejectedIp:
            case TwitchError::rejectedBrowser:
            case TwitchError::accountBanned:
            case TwitchError::closedConnection:
            case TwitchError::rejectedAccount:
                $this->accountBan($this->twitchError);
                break;

            case TwitchError::pageNotFound:
                $this->orderCancel($this->twitchError, OrderCancelReason::wrongData);
                break;

            case TwitchError::actionRequiredPhone:
                $this->orderCancel($this->twitchError, OrderCancelReason::promotableLimits);
                break;

            case TwitchError::pageLoadError:
            case TwitchError::subscriptionFailed:
                $this->changeAccount($this->twitchError);
                break;

            case TwitchError::getStartCountFailed:
                $this->pauseOrderWithErrorStatus($this->twitchError);
                break;

            case TwitchError::streamOffline:
            case TwitchError::streamCommentTimeoutExceeded:
                $this->orderPause();
                break;

            default:
                break;
        }

        parent::handleError();
    }

    private function orderPause(): void
    {
        if ($this->countOrderErrorsQuantity($this->twitchError->value) > $this->twitchError->limit()) {
            PauseTwitchCommentsOrderJob::dispatch($this->workerJob->action->orders()->first());
        }
    }
}
