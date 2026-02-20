<?php

namespace App\Networks\Yappy\Managers\ActionErrors;

use App\Managers\BaseAccountManager;
use App\Managers\DefaultErrorHandler;
use App\Models\WorkerJobError;
use App\Networks\Yappy\Enums\YappyError;

class YappyErrorHandler extends DefaultErrorHandler
{
    protected ?YappyError $yappyError;

    public function __construct(WorkerJobError $error)
    {
        parent::__construct($error);

        $this->yappyError = YappyError::tryFrom($this->error->error_message);
    }

    public function handleError(): void
    {
        switch ($this->yappyError) {
            case YappyError::authFailed:
            case YappyError::authFormTimeout:
            case YappyError::accountBanned:
                $this->accountBan($this->yappyError);
                break;

            case YappyError::vkontakteInvalidPassword:
                $this->vkotakteAccountBan($this->yappyError);
                break;

            default:
                break;
        }

        parent::handleError();
    }

    protected function vkotakteAccountBan($error)
    {
        if ($this->countWorkerJobErrors($error->value) > $error->limit()) {
            $browserProfile = $this->workerJob->browserProfile;
            app(BaseAccountManager::class)->ban($browserProfile->yappyAccount);
            app(BaseAccountManager::class)->ban($browserProfile->vkontakteAccount);
        }
    }
}
