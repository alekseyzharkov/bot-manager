<?php

namespace App\Networks\Telegram\Managers\ActionErrors;

use App\Networks\Telegram\Enums\TelegramError;

class TelegramBotReferralsActionErrorHandler extends TelegramErrorHandler
{
    public function handleError(): void
    {
        switch ($this->telegramError) {
            case TelegramError::accountUnauthorized:
                $this->manageAndroidAccountWorkerJobs();
                break;

            default:
                break;
        }

        parent::handleError();
    }
}
