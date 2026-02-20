<?php

namespace App\Networks\Twitter\Managers\ActionErrors;

use App\Managers\DefaultErrorHandler;
use App\Managers\WorkerJobsManager;
use App\Models\WorkerJobError;
use App\Networks\Twitter\Enums\TwitterError;
use App\Networks\Twitter\Managers\Persons\TwitterAccountManager;

class TwitterErrorHandler extends DefaultErrorHandler
{
    protected ?TwitterError $twitterError;

    public function __construct(WorkerJobError $error)
    {
        parent::__construct($error);

        $this->twitterError = TwitterError::tryFrom($this->error->error_message);
    }

    public function handleError(): void
    {
        switch ($this->twitterError) {
            case TwitterError::authorizationFormError:
                $this->accountCoolDown();
                break;

            case TwitterError::captchaFailed:
            case TwitterError::accountBanned:
                $this->accountBan($this->twitterError);
                break;

            default:
                break;
        }

        parent::handleError();
    }

    protected function accountCoolDown()
    {
        if ($this->countWorkerJobErrors($this->twitterError->value) > $this->twitterError->limit()) {
            $account = $this->workerJob->action->account;
            app(TwitterAccountManager::class)->coolDown($account);
            app(WorkerJobsManager::class)->removeWorkerJobsForAccount($account);
        }
    }
}
