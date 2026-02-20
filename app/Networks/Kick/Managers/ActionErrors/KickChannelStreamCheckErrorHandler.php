<?php

namespace App\Networks\Kick\Managers\ActionErrors;

use App\Networks\Kick\Enums\KickError;
use App\Networks\Kick\Managers\Actions\KickChannelStreamCheckManager;

class KickChannelStreamCheckErrorHandler extends KickErrorHandler
{
    public function handleError(): void
    {
        switch ($this->kickError) {
            case KickError::emailReceiveFailed:
                $this->setEmailInactive($this->kickError);
                $this->actionCancel();
                $this->accountBan($this->kickError);
                break;

            case KickError::channelIdEmpty:
            case KickError::pageNotFound:
                $this->actionCancel();
                break;

            case KickError::streamCheckCloudflareBlocked:
            case KickError::checkOnlineFailed:
                $this->changeCheckingAccount();
                break;

            default:
                break;
        }

        parent::handleError();
    }

    private function actionCancel()
    {
        if ($this->countWorkerJobErrors($this->kickError->value) > $this->kickError->limit()) {
            app(KickChannelStreamCheckManager::class)->cancel($this->workerJob->action);
        }
    }

    private function changeCheckingAccount()
    {
        if ($this->countWorkerJobErrors($this->kickError->value) > $this->kickError->limit()) {
            app(KickChannelStreamCheckManager::class)->changeAccount($this->workerJob->action);
        }
    }
}
