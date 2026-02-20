<?php

namespace App\Networks\Youtube\Managers\ServiceTypes;

class YoutubeCtr extends YoutubeVideoServiceTypeManager
{
    protected const LIKE_CHANCE = 0.03;

    protected function shouldFindByKeywords(): bool
    {
        return true;
    }
}
