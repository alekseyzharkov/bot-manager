<?php

namespace App\Managers\Contracts;

use App\Models\Promotable;

interface PromotableManagerContract
{
    public function getPromotable(string $url): ?Promotable;
}
