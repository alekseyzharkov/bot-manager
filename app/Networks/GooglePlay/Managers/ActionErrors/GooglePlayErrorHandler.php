<?php

namespace App\Networks\GooglePlay\Managers\ActionErrors;

use App\Models\WorkerJobError;
use App\Networks\Google\Managers\ActionErrors\GoogleErrorHandler;
use App\Networks\GooglePlay\Enums\GooglePlayError;

class GooglePlayErrorHandler extends GoogleErrorHandler
{
    protected ?GooglePlayError $googlePlayError;

    public function __construct(WorkerJobError $error)
    {
        parent::__construct($error);

        $this->googlePlayError = GooglePlayError::tryFrom($this->error->error_message);
    }

    public function handleError(): void
    {
        switch ($this->googlePlayError) {
            case GooglePlayError::googleAccountBanned:
                $this->googleAccountBan($this->googlePlayError);
                break;

            case GooglePlayError::captchaFailed:
                $this->changeAccount($this->googlePlayError);
                break;

            case GooglePlayError::required2fa:
                $this->requestOtp();
                break;

            default:
                break;
        }

        parent::handleError();
    }
}
