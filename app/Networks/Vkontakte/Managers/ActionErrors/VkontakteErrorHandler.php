<?php

namespace App\Networks\Vkontakte\Managers\ActionErrors;

use App\Managers\DefaultErrorHandler;
use App\Models\WorkerJobError;
use App\Networks\Vkontakte\Enums\VkontakteError;

class VkontakteErrorHandler extends DefaultErrorHandler
{
    protected ?VkontakteError $vkontakteError;

    public function __construct(WorkerJobError $error)
    {
        parent::__construct($error);

        $this->vkontakteError = VkontakteError::tryFrom($this->error->error_message);
    }
}
