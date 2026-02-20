<?php

namespace App\Managers\ActionErrors;

use App\Enums\AndroidAccountError;
use App\Managers\AndroidAccountManager;
use App\Managers\DefaultErrorHandler;
use App\Models\WorkerJobError;

class AndroidAccountRegistrationActionErrorHandler extends DefaultErrorHandler
{
    protected ?AndroidAccountError $androidError;

    public function __construct(WorkerJobError $error, protected ?array $options = null)
    {
        parent::__construct($error);

        $this->androidError = AndroidAccountError::tryFrom($this->error->error_message);
    }

    public function handleError(): void
    {
        switch ($this->androidError) {
            case AndroidAccountError::androidInitFailed:
                $this->initFailed();
                break;

            default:
                break;
        }

        parent::handleError();
    }

    private function initFailed(): void
    {
        if ($this->countWorkerJobErrors($this->androidError->value) > $this->androidError->limit()) {
            $androidInstanceId = data_get($this->options, 'android_instance_id');
            if ($androidInstanceId) {
                app(AndroidAccountManager::class)
                    ->setInstanceId($this->workerJob->androidAccount, $androidInstanceId);
            }
        }
    }
}
