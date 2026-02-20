<?php

namespace App\Managers\Structures;

use App\Models\Service;
use App\Models\User;

class NewOrder
{
    public function __construct(
        public User $user,
        public Service $service,
        public int $quantity,
        public string $url,
        public array $options,
    ) {
    }
}
