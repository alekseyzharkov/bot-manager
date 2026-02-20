<?php

namespace App\Managers\Contracts;

interface ProxyProviderContract
{
    public function unstuck(): void;

    public function reset(): ?array;
}
