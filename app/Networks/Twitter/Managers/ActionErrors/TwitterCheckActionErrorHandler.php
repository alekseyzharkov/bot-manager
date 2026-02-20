<?php

namespace App\Networks\Twitter\Managers\ActionErrors;

use App\Networks\Twitter\Enums\TwitterError;
use App\Networks\Twitter\Managers\Actions\TwitterChannelFollowersCheckManager;

class TwitterCheckActionErrorHandler extends TwitterErrorHandler
{
    protected const ACTION_MANAGER = TwitterChannelFollowersCheckManager::class;

    public function handleError(): void
    {
        switch ($this->twitterError) {
            case TwitterError::pageLoadFailed:
            case TwitterError::authorizationFailed:
            case TwitterError::closedConnection:
                $this->changeAccount($this->twitterError);
                break;

            case TwitterError::postAccountSuspended:
            case TwitterError::getStartcountFailed:
            case TwitterError::pageNotFound:
                $this->checkActionCancel($this->twitterError);
                break;

            case TwitterError::googleAccountBanned:
                $this->googleAccountBan($this->twitterError);
                break;

            default:
                break;
        }

        parent::handleError();
    }
}
