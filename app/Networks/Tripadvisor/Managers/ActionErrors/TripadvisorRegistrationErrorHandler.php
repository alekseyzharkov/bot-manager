<?php

namespace App\Networks\Tripadvisor\Managers\ActionErrors;

use App\Enums\BasError;
use App\Networks\Tripadvisor\Enums\TripadvisorError;

class TripadvisorRegistrationErrorHandler extends TripadvisorErrorHandler
{
    public function handleError(): void
    {
        switch ($this->tripadvisorError) {
            case TripadvisorError::registrationFailed:
                $this->registrationFailed($this->tripadvisorError);
                break;

            default:
                break;
        }

        switch ($this->basError) {
            case BasError::pageLoadFailed:
                $this->registrationFailed($this->basError);
                break;

            default:
                break;
        }

        parent::handleError();
    }
}
