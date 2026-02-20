<?php

namespace App\Networks\Twitch\Managers\ActionErrors;

use App\Networks\Twitch\Enums\TwitchError;
use App\Networks\Twitch\Managers\Actions\TwitchChannelStreamCheckManager;

class TwitchChannelStreamCheckErrorHandler extends TwitchErrorHandler
{
    public function handleError(): void
    {
        switch ($this->twitchError) {
            case TwitchError::emailReceiveFailed:
                $this->setEmailInactive($this->twitchError);
                $this->actionCancel();
                $this->accountBan($this->twitchError);
                break;

            case TwitchError::pageNotFound:
                $this->actionCancel();
                break;

            case TwitchError::checkOnlineFailed:
                $this->changeCheckingAccount();
                break;

            default:
                break;
        }

        parent::handleError();
    }

    private function actionCancel()
    {
        if ($this->countWorkerJobErrors($this->twitchError->value) > $this->twitchError->limit()) {
            app(TwitchChannelStreamCheckManager::class)->cancel($this->workerJob->action);
        }
    }

    private function changeCheckingAccount()
    {
        if ($this->countWorkerJobErrors($this->twitchError->value) > $this->twitchError->limit()) {
            app(TwitchChannelStreamCheckManager::class)->changeAccount($this->workerJob->action);
        }
    }
}
