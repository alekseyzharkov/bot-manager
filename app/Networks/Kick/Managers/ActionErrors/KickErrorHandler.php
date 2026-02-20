<?php

namespace App\Networks\Kick\Managers\ActionErrors;

use App\Managers\DefaultErrorHandler;
use App\Models\WorkerJobError;
use App\Networks\Kick\Enums\KickError;

class KickErrorHandler extends DefaultErrorHandler
{
    protected ?KickError $kickError;

    public function __construct(WorkerJobError $error)
    {
        parent::__construct($error);

        $this->kickError = KickError::tryFrom($this->error->error_message);
    }

    public function handleError(): void
    {
        switch ($this->kickError) {
            case KickError::lockedByCloudflare:
                $this->accountBan($this->kickError);
                break;

            default:
                break;
        }

        parent::handleError();
    }
}
