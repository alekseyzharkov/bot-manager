<?php

namespace App\Networks\Trustpilot\Managers\ActionErrors;

use App\Networks\Trustpilot\Enums\TrustpilotError;

class TrustpilotAccountRegistrationErrorHandler extends TrustpilotErrorHandler
{
    public function handleError(): void
    {
        switch ($this->trustpilotError) {
            case TrustpilotError::emailReceiveFailed:
                $this->setEmailInactive($this->trustpilotError);
                $this->registrationFailed($this->trustpilotError);
                break;

            case TrustpilotError::accountRejected:
                $this->registrationFailed($this->trustpilotError);
                break;

            default:
                break;
        }

        parent::handleError();
    }
}
