<?php

namespace App\Networks\Tripadvisor\Managers\ActionErrors;

use App\Networks\Tripadvisor\Enums\TripadvisorError;

class TripadvisorActionErrorHandler extends TripadvisorErrorHandler
{
    public function handleError(): void
    {
        switch ($this->tripadvisorError) {
            case TripadvisorError::accountBanned:
            case TripadvisorError::authFailed:
                $this->accountBan($this->tripadvisorError);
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
