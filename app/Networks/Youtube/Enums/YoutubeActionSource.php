<?php

namespace App\Networks\Youtube\Enums;

use App\Enums\EnterUrlType;
use App\Models\Promotable;
use App\Networks\Youtube\Models\YoutubeChannel;
use App\Networks\Youtube\Models\YoutubeVideo;
use App\Traits\HasArrays;

enum YoutubeActionSource: string
{
    use HasArrays;

    case search = 'search';
    case index = 'suggested';
    case channelPage = 'channel_page';
    case direct = 'direct';

    public function enterUrlType(): string
    {
        return match ($this) {
            self::search,
            self::index => EnterUrlType::index->value,
            self::channelPage => EnterUrlType::channelPage->value,
            self::direct => EnterUrlType::videoPage->value,
        };
    }

    public static function active(Promotable $promotable): array
    {
        switch (get_class($promotable)) {
            case YoutubeVideo::class:
                return [
                    self::search,
                    self::index,
                    self::direct,
                    self::channelPage,
                ];
            case YoutubeChannel::class:
                return [
                    self::channelPage,
                ];
            default:
                return [];
        }
    }
}
