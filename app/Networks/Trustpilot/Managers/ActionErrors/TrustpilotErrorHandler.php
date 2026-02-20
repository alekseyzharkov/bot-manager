<?php

namespace App\Networks\Trustpilot\Managers\ActionErrors;

use App\Managers\DefaultErrorHandler;
use App\Models\WorkerJobError;
use App\Networks\Trustpilot\Enums\TrustpilotError;

class TrustpilotErrorHandler extends DefaultErrorHandler
{
    protected ?TrustpilotError $trustpilotError;

    public function __construct(WorkerJobError $error)
    {
        parent::__construct($error);

        $this->trustpilotError = TrustpilotError::tryFrom($this->error->error_message);
    }

    public function handleError(): void
    {
        switch ($this->trustpilotError) {
            case TrustpilotError::accountBanned:
                $this->accountBan($this->trustpilotError);
                break;

            default:
                break;
        }

        parent::handleError();
    }
}
