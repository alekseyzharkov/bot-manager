<?php

namespace App\Networks\Google\Managers\ActionErrors;

use App\Managers\DefaultErrorHandler;
use App\Models\WorkerJobError;
use App\Networks\Google\Enums\GoogleError;
use App\Networks\Google\Managers\Persons\GoogleAccountManager;

class GoogleErrorHandler extends DefaultErrorHandler
{
    protected ?GoogleError $googleError;

    public function __construct(WorkerJobError $error)
    {
        parent::__construct($error);

        $this->googleError = GoogleError::tryFrom($this->error->error_message);
    }

    public function handleError(): void
    {
        switch ($this->googleError) {
            case GoogleError::accountBanned:
            case GoogleError::captchaFailed:
                $this->googleAccountBan($this->googleError);
                break;

            case GoogleError::required2fa:
                $this->requestOtp();
                break;

            default:
                break;
        }

        parent::handleError();
    }

    protected function requestOtp()
    {
        $googleAccount = $this->workerJob->action->account;

        if ($this->countWorkerJobErrors($this->googleError->value) > $this->googleError->limit()) {
            app(GoogleAccountManager::class)->requireOtp($googleAccount);
        }
    }
}
