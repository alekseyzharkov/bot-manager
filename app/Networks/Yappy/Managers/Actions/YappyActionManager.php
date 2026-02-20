<?php

namespace App\Networks\Yappy\Managers\Actions;

use App\Managers\Actions\DefaultActionTypeManager;
use App\Networks\Yappy\Managers\ActionErrors\YappyActionErrorHandler;

class YappyActionManager extends DefaultActionTypeManager
{
    protected const MAX_CONCURRENT_JOBS_QUANTITY = 10;
    protected const ERROR_HANDLE_MANAGER = YappyActionErrorHandler::class;
}
