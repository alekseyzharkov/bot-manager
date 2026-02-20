<?php

namespace App\Networks\Rutube\Managers\ActionErrors;

use App\Enums\BasError;
use App\Networks\Rutube\Enums\RutubeError;

class RutubeActionErrorHandler extends RutubeErrorHandler
{
    public function handleError(): void
    {
        switch ($this->rutubeError) {
            case RutubeError::emailReceiveFailed:
                $this->setEmailInactive($this->rutubeError);
                $this->accountBan($this->rutubeError);
                break;

            case RutubeError::accountBanned:
                $this->accountBan($this->rutubeError);
                break;

            case RutubeError::followCheckFailed:
                $this->pauseOrderWithErrorStatus($this->rutubeError);
                break;

            default:
                break;
        }

        switch ($this->basError) {
            case BasError::unknownError:
                $this->pauseOrderWithErrorStatus($this->basError);
                break;

            default:
                break;
        }

        parent::handleError();
    }
}
