<?php

namespace App\Networks\Youtube\Managers\ActionErrors;

use App\Enums\OrderCancelReason;
use App\Networks\Google\Enums\GoogleError;
use App\Networks\Google\Managers\ActionErrors\GoogleErrorHandler;

class YoutubeErrorHandler extends GoogleErrorHandler
{
    public function handleError(): void
    {
        switch ($this->googleError) {
            case GoogleError::youtubeVideoSearchFailed:
            case GoogleError::youtubeCommentFailed:
            case GoogleError::youtubeSubscriptionFailed:
                $this->pauseOrderWithErrorStatus($this->googleError);
                break;

            case GoogleError::youtubeVideoCommentingPaused:
            case GoogleError::youtubePageLoadFailed:
            case GoogleError::authFailed:
                $this->changeAccount($this->googleError);
                break;

            case GoogleError::youtubeAccountTerminated:
                $this->orderCancel($this->googleError, OrderCancelReason::badPromotable);
                break;

            case GoogleError::youtubeVideoUnavailable:
            case GoogleError::youtubeCommentingTurnedOff:
                $this->orderCancel($this->googleError, OrderCancelReason::promotableLimits);
                break;

            default:
                break;
        }

        parent::handleError();
    }
}
