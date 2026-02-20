<?php

namespace App\Networks\Google\Managers\ActionErrors;

use App\Networks\Google\Enums\GoogleError;

class GoogleAccountWarmupErrorHandler extends GoogleErrorHandler
{
    public function handleError(): void
    {
        switch ($this->googleError) {
            case GoogleError::authFailed:
                $this->googleAccountBan($this->googleError);
                break;

            default:
                break;
        }

        parent::handleError();
    }
}
