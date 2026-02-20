<?php

namespace App\Managers\Contracts;

interface ActionErrorContract
{
    public function handleError(): void;
}
