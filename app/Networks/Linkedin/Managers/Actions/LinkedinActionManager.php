<?php

namespace App\Networks\Linkedin\Managers\Actions;

use App\Managers\Actions\DefaultActionTypeManager;
use App\Networks\Linkedin\Managers\ActionErrors\LinkedinErrorHandler;

class LinkedinActionManager extends DefaultActionTypeManager
{
    protected const MAX_CONCURRENT_JOBS_QUANTITY = 2;
    protected const ERROR_HANDLE_MANAGER = LinkedinErrorHandler::class;
}
