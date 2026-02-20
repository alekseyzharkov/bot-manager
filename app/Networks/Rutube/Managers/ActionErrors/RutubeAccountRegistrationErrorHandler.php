<?php

namespace App\Networks\Rutube\Managers\ActionErrors;

use App\Networks\Rutube\Enums\RutubeError;
use App\Networks\Rutube\Managers\Persons\RutubeAccountManager;

class RutubeAccountRegistrationErrorHandler extends RutubeErrorHandler
{
    public function handleError(): void
    {
        switch ($this->rutubeError) {
            case RutubeError::emailReceiveFailed:
                $this->setEmailInactive($this->rutubeError);
                $this->accountRefresh();
                break;

            case RutubeError::rejectedAccount:
                $this->accountRefresh();
                break;

            case RutubeError::accountBanned:
                $this->registrationFailed($this->rutubeError);
                break;

            default:
                break;
        }

        parent::handleError();
    }

    private function accountRefresh(): void
    {
        $rutubeManager = app(RutubeAccountManager::class);
        $rutubeAccount = $this->workerJob->action->account;

        if ($this->countWorkerJobErrors($this->rutubeError->value) > $this->rutubeError->finalLimit()) {
            $rutubeManager->ban($rutubeAccount);

            return;
        }

        if ($this->countWorkerJobErrors($this->rutubeError->value) > $this->rutubeError->limit()) {
            if (!$rutubeManager->refreshAccountData($rutubeAccount)) {
                $rutubeManager->ban($rutubeAccount);
            }
        }
    }
}
