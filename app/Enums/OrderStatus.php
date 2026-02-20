<?php

namespace App\Enums;

enum OrderStatus: string
{
    case pending = 'pending';
    case onHold = 'on_hold';
    case error = 'error';
    case inProcess = 'in_processing';
    case completed = 'completed';
    case canceled = 'canceled';
    case partial = 'partial';
    case inRefill = 'in_refilling';
    case nonrefillable = 'completed_nonrefillable';

    public function external(): OrderStatus
    {
        return match ($this) {
            self::canceled,
            self::partial => self::canceled,
            self::pending,
            self::onHold,
            self::error,
            self::inProcess => self::inProcess,
            self::inRefill,
            self::nonrefillable,
            self::completed => self::completed,
        };
    }

    public static function closed(): array
    {
        return [
            self::canceled,
            self::completed,
            self::nonrefillable,
            self::partial,
        ];
    }
}
