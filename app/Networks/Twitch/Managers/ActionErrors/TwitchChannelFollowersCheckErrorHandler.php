<?php

namespace App\Networks\Twitch\Managers\ActionErrors;

use App\Networks\Twitch\Enums\TwitchError;
use App\Networks\Twitch\Managers\Actions\TwitchChannelFollowersCheckManager;

class TwitchChannelFollowersCheckErrorHandler extends TwitchErrorHandler
{
    protected const ACTION_MANAGER = TwitchChannelFollowersCheckManager::class;

    public function handleError(): void
    {
        switch ($this->twitchError) {
            case TwitchError::emailReceiveFailed:
                $this->setEmailInactive($this->twitchError);
                $this->checkActionCancel($this->twitchError);
                $this->accountBan($this->twitchError);
                break;

            case TwitchError::getStartCountFailed:
            case TwitchError::pageNotFound:
                $this->checkActionCancel($this->twitchError);
                break;

            default:
                break;
        }

        parent::handleError();
    }
}
