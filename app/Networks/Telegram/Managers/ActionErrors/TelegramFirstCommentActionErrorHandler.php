<?php

namespace App\Networks\Telegram\Managers\ActionErrors;

use App\Networks\Telegram\Enums\TelegramError;

class TelegramFirstCommentActionErrorHandler extends TelegramErrorHandler
{
    public function handleError(): void
    {
        switch ($this->telegramError) {
            case TelegramError::accountUnauthorized:
                $this->manageAccountWorkerJobs();
                break;

            case TelegramError::setAvatarFailed:
            case TelegramError::savingBioFailed:
                $this->pauseOrderWithErrorStatus($this->telegramError);
                break;

            case TelegramError::accountLostProductivity:
                $this->changeAccount($this->telegramError);
                break;

            default:
                break;
        }

        parent::handleError();
    }
}
