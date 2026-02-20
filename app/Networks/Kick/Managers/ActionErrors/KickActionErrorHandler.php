<?php

namespace App\Networks\Kick\Managers\ActionErrors;

use App\Enums\BasError;
use App\Enums\OrderCancelReason;
use App\Enums\OrderStatus;
use App\Jobs\SetWorkerJobFailedStatusJob;
use App\Managers\BaseAccountManager;
use App\Managers\OrderManager;
use App\Networks\Kick\Enums\KickError;
use App\Networks\Kick\Jobs\PauseKickCommentsOrderJob;
use App\Networks\Kick\Managers\Persons\KickAccountManager;

class KickActionErrorHandler extends KickErrorHandler
{
    public function handleError(): void
    {
        switch ($this->kickError) {
            case KickError::emailReceiveFailed:
                $this->setEmailInactive($this->kickError);
                $this->accountBan($this->kickError);
                break;

            case KickError::notFoundButton:
            case KickError::subscriptionFailed:
            case KickError::siteBusy:
                $this->changeAccount($this->kickError);
                break;

            case KickError::streamOffline:
                $this->orderPause();
                break;

            case KickError::emojisOnly:
            case KickError::streamCommentTimeoutExceeded:
                $this->orderCancel($this->kickError, OrderCancelReason::promotableLimits);
                break;

            case KickError::accountBanned:
                $this->accountBan($this->kickError);
                break;

            case KickError::rejectedBrowser:
                $this->accountBanOnRejectedBrowser();
                break;

            case KickError::pageNotFound:
                $this->pauseOrderOrChangeAccount();
                break;

            case KickError::actionFailed:
            case KickError::getStartCountFailed:
                $this->pauseOrderWithErrorStatus($this->kickError, 10);
                break;

            default:
                break;
        }

        switch ($this->basError) {
            case BasError::scriptTimeout:
                $this->accountBan($this->basError);
                break;

            default:
                break;
        }

        parent::handleError();
    }

    protected function changeAccount($error): void
    {
        if ($this->countWorkerJobErrors($error->value) > $error->limit()) {
            SetWorkerJobFailedStatusJob::dispatch($this->workerJob);

            $kickAccount = $this->workerJob->action->account;
            if (app(KickAccountManager::class)->accountCanBeFrozen($kickAccount)) {
                app(BaseAccountManager::class)->freeze($kickAccount);
            }
        }
    }

    private function pauseOrderOrChangeAccount(): void
    {
        if ($this->countWorkerJobErrors($this->kickError->value) > $this->kickError->limit()) {
            SetWorkerJobFailedStatusJob::dispatch($this->workerJob);
        }

        if ($this->countOrderErrorsQuantity($this->kickError->value) > $this->kickError->finalLimit()) {
            app(OrderManager::class)
                ->setOrder($this->workerJob->action->orders->first())
                ->pauseWithStatus(OrderStatus::error);
        }
    }

    private function accountBanOnRejectedBrowser(): void
    {
        if ($this->countAccountErrorsQuantity($this->kickError->value) > $this->kickError->limit()) {
            app(BaseAccountManager::class)->ban($this->workerJob->action->account);
        }
    }

    private function orderPause(): void
    {
        if ($this->countOrderErrorsQuantity($this->kickError->value) > $this->kickError->limit()) {
            PauseKickCommentsOrderJob::dispatch($this->workerJob->action->orders()->first());
        }
    }
}
