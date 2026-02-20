<?php

namespace App\Networks\Rutube\Managers\Actions;

use App\Managers\Actions\DefaultActionTypeManager;
use App\Networks\Rutube\Managers\ActionErrors\RutubeActionErrorHandler;

class RutubeActionManager extends DefaultActionTypeManager
{
    protected const MAX_CONCURRENT_JOBS_QUANTITY = 50;
    protected const ERROR_HANDLE_MANAGER = RutubeActionErrorHandler::class;
}
