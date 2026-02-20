<?php

namespace App\Networks\Kick\Managers\ActionErrors;

use App\Networks\Kick\Enums\KickError;
use App\Networks\Kick\Managers\Actions\KickChannelFollowersCheckManager;

class KickChannelFollowersCheckErrorHandler extends KickErrorHandler
{
    protected const ACTION_MANAGER = KickChannelFollowersCheckManager::class;

    public function handleError(): void
    {
        switch ($this->kickError) {
            case KickError::emailReceiveFailed:
                $this->setEmailInactive($this->kickError);
                $this->checkActionCancel($this->kickError);
                $this->accountBan($this->kickError);
                break;

            case KickError::getStartCountFailed:
            case KickError::pageNotFound:
                $this->checkActionCancel($this->kickError);
                break;

            default:
                break;
        }

        parent::handleError();
    }
}
