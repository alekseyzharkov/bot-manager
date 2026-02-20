<?php

namespace App\Networks\Telegram\Managers\Actions;

use App\Managers\Actions\DefaultActionTypeManager;
use App\Networks\Telegram\Managers\ActionErrors\TelegramBotReferralsActionErrorHandler;

class TelegramBotReferralsActionManager extends DefaultActionTypeManager
{
    protected const MAX_CONCURRENT_JOBS_QUANTITY = 20;
    protected const ERROR_HANDLE_MANAGER = TelegramBotReferralsActionErrorHandler::class;
}
