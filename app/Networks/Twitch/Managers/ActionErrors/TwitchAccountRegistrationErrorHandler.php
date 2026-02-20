<?php

namespace App\Networks\Twitch\Managers\ActionErrors;

use App\Enums\BasError;
use App\Networks\Twitch\Enums\TwitchError;
use App\Networks\Twitch\Managers\Persons\TwitchAccountManager;

class TwitchAccountRegistrationErrorHandler extends TwitchErrorHandler
{
    public function handleError(): void
    {
        switch ($this->twitchError) {
            case TwitchError::emailReceiveFailed:
                $this->setEmailInactive($this->twitchError);
                $this->accountRefresh();
                break;

            case TwitchError::rejectedIp:
            case TwitchError::rejectedBrowser:
            case TwitchError::closedConnection:
                $this->registrationFailed($this->twitchError);
                break;

            case TwitchError::rejectedAccount:
                $this->accountRefresh();
                break;

            default:
                break;
        }

        switch ($this->basError) {
            case BasError::scriptTimeout:
                $this->registrationFailed($this->basError);
                break;

            default:
                break;
        }

        parent::handleError();
    }

    private function accountRefresh(): void
    {
        $twitchManager = app(TwitchAccountManager::class);
        $twitchAccount = $this->workerJob->action->account;

        if ($this->countWorkerJobErrors($this->twitchError->value) > $this->twitchError->finalLimit()) {
            $twitchManager->ban($twitchAccount);

            return;
        }

        if ($this->countWorkerJobErrors($this->twitchError->value) > $this->twitchError->limit()) {
            if (!$twitchManager->refreshAccountData($twitchAccount)) {
                $twitchManager->ban($twitchAccount);
            }
        }
    }
}
