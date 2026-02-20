<?php

namespace App\Networks\Youtube\Managers\Actions;

use App\Managers\Actions\DefaultActionTypeManager;
use App\Networks\Youtube\Managers\ActionErrors\YoutubeErrorHandler;

class YoutubeActionManager extends DefaultActionTypeManager
{
    protected const MAX_CONCURRENT_JOBS_QUANTITY = 100;
    protected const ERROR_HANDLE_MANAGER = YoutubeErrorHandler::class;
}
