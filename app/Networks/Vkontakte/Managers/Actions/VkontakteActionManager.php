<?php

namespace App\Networks\Vkontakte\Managers\Actions;

use App\Managers\Actions\DefaultActionTypeManager;
use App\Networks\Vkontakte\Managers\ActionErrors\VkontakteActionErrorHandler;

class VkontakteActionManager extends DefaultActionTypeManager
{
    protected const MAX_CONCURRENT_JOBS_QUANTITY = 100;
    protected const ERROR_HANDLE_MANAGER = VkontakteActionErrorHandler::class;
}
