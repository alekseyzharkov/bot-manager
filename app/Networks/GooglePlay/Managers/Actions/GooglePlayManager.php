<?php

namespace App\Networks\GooglePlay\Managers\Actions;

use App\Managers\Actions\DefaultActionTypeManager;
use App\Networks\GooglePlay\Managers\ActionErrors\GooglePlayErrorHandler;

class GooglePlayManager extends DefaultActionTypeManager
{
    protected const MAX_CONCURRENT_JOBS_QUANTITY = 5;
    protected const ERROR_HANDLE_MANAGER = GooglePlayErrorHandler::class;
}
