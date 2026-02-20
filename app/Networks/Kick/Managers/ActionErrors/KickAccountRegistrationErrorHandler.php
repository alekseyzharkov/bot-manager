<?php

namespace App\Networks\Kick\Managers\ActionErrors;

use App\Enums\BasError;
use App\Networks\Kick\Enums\KickError;
use App\Networks\Kick\Managers\Persons\KickAccountManager;

class KickAccountRegistrationErrorHandler extends KickErrorHandler
{
    public function handleError(): void
    {
        switch ($this->kickError) {
            case KickError::emailReceiveFailed:
                $this->setEmailInactive($this->kickError);
                $this->accountRefresh();
                break;

            case KickError::accountBanned:
            case KickError::rejectedBrowser:
                $this->registrationFailed($this->kickError);
                break;

            case KickError::rejectedEmail:
            case KickError::rejectedAccount:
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
        $kickManager = app(KickAccountManager::class);
        $kickAccount = $this->workerJob->action->account;

        if ($this->countWorkerJobErrors($this->kickError->value) > $this->kickError->finalLimit()) {
            $kickManager->ban($kickAccount);

            return;
        }

        if ($this->countWorkerJobErrors($this->kickError->value) > $this->kickError->limit()) {
            if (!$kickManager->refreshAccountData($kickAccount)) {
                $kickManager->ban($kickAccount);
            }
        }
    }
}
