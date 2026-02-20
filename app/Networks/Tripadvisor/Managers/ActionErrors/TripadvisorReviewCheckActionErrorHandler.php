<?php

namespace App\Networks\Tripadvisor\Managers\ActionErrors;

class TripadvisorReviewCheckActionErrorHandler extends TripadvisorErrorHandler
{
    public function handleError(): void
    {
        switch ($this->tripadvisorError) {
            default:
                break;
        }

        switch ($this->basError) {
            default:
                break;
        }

        parent::handleError();
    }
}
