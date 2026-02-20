<?php

namespace App\Networks\Rutube\Managers\ActionErrors;

use App\Managers\DefaultErrorHandler;
use App\Models\WorkerJobError;
use App\Networks\Rutube\Enums\RutubeError;

class RutubeErrorHandler extends DefaultErrorHandler
{
    protected ?RutubeError $rutubeError;

    public function __construct(WorkerJobError $error)
    {
        parent::__construct($error);

        $this->rutubeError = RutubeError::tryFrom($this->error->error_message);
    }
}
