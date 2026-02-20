<?php

namespace App\Networks\Vkontakte\Managers\ActionErrors;

use App\Enums\BasError;
use App\Models\WorkerJobError;
use App\Networks\Vkontakte\Enums\VkontakteError;

class VkontakteActionErrorHandler extends VkontakteErrorHandler
{
    protected ?VkontakteError $vkontakteError;

    public function __construct(WorkerJobError $error)
    {
        parent::__construct($error);

        $this->vkontakteError = VkontakteError::tryFrom($this->error->error_message);
    }

    public function handleError(): void
    {
        switch ($this->vkontakteError) {
            case VkontakteError::invalidLogin:
            case VkontakteError::accountBanned:
            case VkontakteError::accountUnauthorized:
            case VkontakteError::authTimeout:
            case VkontakteError::captchaResolveFailed:
            case VkontakteError::invalidPassword:
            case VkontakteError::authCheckFailed:
            case VkontakteError::rejectedBrowser:
                $this->accountBan($this->vkontakteError);
                break;

            case VkontakteError::pageLoadFailed:
                $this->changeAccount($this->vkontakteError);
                break;

            default:
                break;
        }

        switch ($this->basError) {
            case BasError::unknownError:
                $this->changeAccount($this->basError);
                break;

            default:
                break;
        }

        parent::handleError();
    }
}
