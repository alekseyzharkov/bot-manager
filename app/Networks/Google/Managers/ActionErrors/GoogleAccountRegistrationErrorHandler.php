<?php

namespace App\Networks\Google\Managers\ActionErrors;

use App\Enums\BasError;

class GoogleAccountRegistrationErrorHandler extends GoogleErrorHandler
{
    public function handleError(): void
    {
        switch ($this->basError) {
            case BasError::scriptTimeout:
                $this->registrationFailed($this->basError);
                break;

            default:
                break;
        }

        parent::handleError();
    }
}
