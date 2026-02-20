<?php

namespace App\Enums;

enum WorkerJobStatus: string
{
    case new = 'new';
    case inProcess = 'in_processing';
    case shadowProcess = 'shadow_processing';
    case paused = 'paused';
    case completed = 'completed';
    case failed = 'failed';
    case canceled = 'canceled';

    public static function active(): array
    {
        return [
            self::new,
            self::inProcess,
            self::shadowProcess,
            self::completed,
            self::paused,
        ];
    }

    public static function activeWithFailed(): array
    {
        return array_merge(self::active(), [
            self::failed,
        ]);
    }

    public static function open(): array
    {
        return [
            self::new,
            self::inProcess,
            self::shadowProcess,
            self::paused,
        ];
    }

    public static function openWithFailed(): array
    {
        return array_merge(self::open(), [
            self::failed,
        ]);
    }
}
