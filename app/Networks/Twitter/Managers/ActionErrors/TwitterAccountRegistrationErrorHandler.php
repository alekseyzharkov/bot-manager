<?php

namespace App\Networks\Twitter\Managers\ActionErrors;

use App\Managers\BaseAccountManager;
use App\Managers\WorkerJobsManager;
use App\Networks\Twitter\Enums\TwitterError;

class TwitterAccountRegistrationErrorHandler extends TwitterErrorHandler
{
    public function handleError(): void
    {
        switch ($this->twitterError) {
            case TwitterError::accountRegistrationError:
            case TwitterError::phoneRequired:
            case TwitterError::authorizationFailed:
            case TwitterError::rejectedBrowser:
                $this->registrationFailed($this->twitterError);
                break;

            case TwitterError::googleAccountBanned:
                $this->googleAccountBan($this->twitterError);
                break;

            case TwitterError::usernameMissing:
                $this->setUnauthorized();
                break;

            case TwitterError::closedConnection:
                $this->jobPostpone($this->twitterError, 1440);
                break;

            default:
                break;
        }

        parent::handleError();
    }

    private function setUnauthorized()
    {
        if ($this->countWorkerJobErrors($this->twitterError->value) > $this->twitterError->limit()) {
            app(BaseAccountManager::class)->setUnauthorized($this->workerJob->action->account);
            app(WorkerJobsManager::class)->cancelMany([$this->workerJob->id]);
        }
    }
}
