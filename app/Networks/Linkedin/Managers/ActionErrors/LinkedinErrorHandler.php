<?php

namespace App\Networks\Linkedin\Managers\ActionErrors;

use App\Managers\DefaultErrorHandler;
use App\Models\WorkerJobError;
use App\Networks\Linkedin\Enums\LinkedinError;

class LinkedinErrorHandler extends DefaultErrorHandler
{
    protected ?LinkedinError $linkedinError;

    public function __construct(WorkerJobError $error)
    {
        parent::__construct($error);

        $this->linkedinError = LinkedinError::tryFrom($this->error->error_message);
    }

    public function handleError(): void
    {
        switch ($this->linkedinError) {
            case LinkedinError::accountBanned:
                $this->accountBan($this->linkedinError);
                break;

            default:
                break;
        }

        parent::handleError();
    }
}
