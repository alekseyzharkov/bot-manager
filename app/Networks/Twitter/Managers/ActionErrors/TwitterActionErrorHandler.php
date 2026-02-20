<?php

namespace App\Networks\Twitter\Managers\ActionErrors;

use App\Enums\BasError;
use App\Enums\OrderCancelReason;
use App\Enums\OrderStatus;
use App\Jobs\ResumePausedOrder;
use App\Managers\OrderManager;
use App\Networks\Twitter\Enums\TwitterError;

class TwitterActionErrorHandler extends TwitterErrorHandler
{
    public function handleError(): void
    {
        switch ($this->twitterError) {
            case TwitterError::emailReceiveFailed:
                $this->setEmailInactive($this->twitterError);
                $this->accountBan($this->twitterError);
                break;

            case TwitterError::spaceListeningNotStarted:
                $this->pauseOrderForMinutes($this->twitterError, 30);
                break;

            case TwitterError::gmailFailed:
            case TwitterError::authorizationFailed:
            case TwitterError::rejectedBrowser:
                $this->accountBan($this->twitterError);
                break;

            case TwitterError::googleAccountBanned:
                $this->googleAccountBan($this->twitterError);
                break;

            case TwitterError::postAccountSuspended:
            case TwitterError::pageNotFound:
            case TwitterError::postOtdated:
                $this->orderCancel($this->twitterError, OrderCancelReason::badPromotable);
                break;

            case TwitterError::spaceListeningStoped:
            case TwitterError::delayedSubscription:
            case TwitterError::noCommentBox:
                $this->orderCancel($this->twitterError, OrderCancelReason::promotableLimits);
                break;

            case TwitterError::followCheckFailed:
                $this->pauseOrderWithErrorStatus($this->twitterError, 5);
                $this->changeAccount($this->twitterError);
                break;

            case TwitterError::noRepostButton:
                $this->pauseOrderWithErrorStatus($this->twitterError, 5);
                break;

            case TwitterError::getStartcountFailed:
                $this->pauseOrderWithErrorStatus($this->twitterError);
                break;

            case TwitterError::noSendCommentsButton:
            case TwitterError::noFollowButton:
            case TwitterError::closedConnection:
            case TwitterError::pageLoadFailed:
            case TwitterError::gmailReceiveFailed:
                $this->changeAccount($this->twitterError);
                break;

            case TwitterError::dailyLimit:
                $this->accountCoolDown();
                break;

            default:
                break;
        }

        switch ($this->basError) {
            case BasError::unknownError:
                $this->pauseOrderWithErrorStatus($this->basError, 10);
                break;

            default:
                break;
        }

        parent::handleError();
    }

    protected function pauseOrderForMinutes($error, int $minutes): void
    {
        if ($this->countOrderErrorsQuantity($error->value) > $error->limit()) {
            $order = $this->workerJob->action->orders->first();
            app(OrderManager::class)
                ->setOrder($order)
                ->pauseWithStatus(OrderStatus::onHold);

            ResumePausedOrder::dispatch($order)->delay(now()->addMinutes($minutes));
        }
    }
}
