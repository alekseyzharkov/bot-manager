<?php

namespace App\Networks\Yappy\Managers\ActionErrors;

use App\Enums\OrderCancelReason;
use App\Networks\Yappy\Enums\YappyError;

class YappyActionErrorHandler extends YappyErrorHandler
{
    public function handleError(): void
    {
        switch ($this->yappyError) {
            case YappyError::likeFailed:
                $this->orderCancel($this->yappyError, OrderCancelReason::wrongData);
                break;

            case YappyError::pageLoadFailed:
                $this->changeAccount($this->yappyError);
                break;

            default:
                break;
        }

        parent::handleError();
    }
}
