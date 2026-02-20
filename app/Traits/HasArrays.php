<?php

namespace App\Traits;

trait HasArrays
{
    public static function all(): array
    {
        return array_column(self::cases(), 'value');
    }
}
