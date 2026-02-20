<?php

namespace App\Enums;

enum AndroidAccountError: string
{
    case androidInitFailed = 'android init failed';

    public function limit(): int
    {
        return match ($this) {
            default => 0,
        };
    }
}
