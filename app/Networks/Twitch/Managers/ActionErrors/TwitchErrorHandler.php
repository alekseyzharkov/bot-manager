<?php

namespace App\Networks\Twitch\Managers\ActionErrors;

use App\Managers\DefaultErrorHandler;
use App\Models\WorkerJobError;
use App\Networks\Twitch\Enums\TwitchError;

class TwitchErrorHandler extends DefaultErrorHandler
{
    protected ?TwitchError $twitchError;

    public function __construct(WorkerJobError $error)
    {
        parent::__construct($error);

        $this->twitchError = TwitchError::tryFrom($this->error->error_message);
    }
}
