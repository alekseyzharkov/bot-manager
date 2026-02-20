<?php

namespace App\Networks\Tripadvisor\Managers\ActionErrors;

use App\Managers\DefaultErrorHandler;
use App\Models\WorkerJobError;
use App\Networks\Tripadvisor\Enums\TripadvisorError;

class TripadvisorErrorHandler extends DefaultErrorHandler
{
    protected ?TripadvisorError $tripadvisorError;

    public function __construct(WorkerJobError $error)
    {
        parent::__construct($error);

        $this->tripadvisorError = TripadvisorError::tryFrom($this->error->error_message);
    }
}
