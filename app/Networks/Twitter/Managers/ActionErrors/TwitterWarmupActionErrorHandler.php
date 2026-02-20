<?php

namespace App\Networks\Twitter\Managers\ActionErrors;

use App\Networks\Twitter\Enums\TwitterError;

class TwitterWarmupActionErrorHandler extends TwitterErrorHandler
{
    public function handleError(): void
    {
        switch ($this->twitterError) {
            case TwitterError::googleAccountBanned:
                $this->googleAccountBan($this->twitterError);
                break;

            case TwitterError::gmailFailed:
            case TwitterError::authorizationFailed:
            case TwitterError::rejectedBrowser:
                $this->accountBan($this->twitterError);
                break;

            case TwitterError::emailReceiveFailed:
                $this->setEmailInactive($this->twitterError);
                $this->accountBan($this->twitterError);
                break;

            case TwitterError::dailyLimit:
                $this->accountCoolDown();
                break;

            case TwitterError::pageLoadFailed:
            case TwitterError::closedConnection:
                $this->jobPostpone($this->twitterError, 120);
                break;

            default:
                break;
        }

        parent::handleError();
    }
}
