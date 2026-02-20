<?php

namespace App\Managers\Promotables;

use App\Managers\Contracts\PromotableManagerContract;
use App\Models\Promotable;

class NoPromotableManager implements PromotableManagerContract
{
    public function getPromotable(string $url): ?Promotable
    {
        return null;
    }
}
