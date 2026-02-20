<?php

namespace App\Networks\Trustpilot\Managers\ActionErrors;

use App\Enums\OrderCancelReason;
use App\Enums\OrderStatus;
use App\Managers\OrderManager;
use App\Networks\Trustpilot\Enums\TrustpilotError;

class TrustpilotActionErrorHandler extends TrustpilotErrorHandler
{
    public function handleError(): void
    {
        switch ($this->trustpilotError) {
            case TrustpilotError::emailReceiveFailed:
                $this->setEmailInactive($this->trustpilotError);
                $this->accountBan($this->trustpilotError);
                break;

            case TrustpilotError::reviewPageNotFound:
            case TrustpilotError::websiteClosed:
                $this->orderCancel($this->trustpilotError, OrderCancelReason::badPromotable);
                break;

            case TrustpilotError::pageLoadError:
            case TrustpilotError::formLoadFailed:
                $this->changeAccount($this->trustpilotError);
                $this->pauseOrderWithErrorStatusOnFinalLimit();
                break;

            case TrustpilotError::reviewUrlResolveFailed:
            case TrustpilotError::accountRejected:
                $this->changeAccount($this->trustpilotError);
                break;

            default:
                break;
        }

        parent::handleError();
    }

    private function pauseOrderWithErrorStatusOnFinalLimit()
    {
        if ($this->countOrderErrorsQuantity($this->trustpilotError->value) > $this->trustpilotError->finalLimit()) {
            app(OrderManager::class)
                ->setOrder($this->workerJob->action->orders->first())
                ->pauseWithStatus(OrderStatus::error);
        }
    }
}
