<?php

namespace App\Networks\Vkontakte\Managers\ActionErrors;

use App\Networks\Vkontakte\Enums\VkontakteError;

class VkontakteAuthenticationErrorHandler extends VkontakteErrorHandler
{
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
                $this->registrationFailed($this->vkontakteError);
                break;

            default:
                break;
        }

        parent::handleError();
    }
}
