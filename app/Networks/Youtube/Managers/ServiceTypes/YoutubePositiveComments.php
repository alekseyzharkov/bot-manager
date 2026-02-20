<?php

namespace App\Networks\Youtube\Managers\ServiceTypes;

use App\Models\PositiveComment;
use App\Models\Promotable;
use App\Models\Service;

class YoutubePositiveComments extends YoutubeVideoServiceTypeManager
{
    protected const LIKE_CHANCE = 0.5;

    public function manageOrderOptions(): void
    {
    }

    public function promotableOrderQuantity(Service $service, Promotable $promotable): int
    {
        return 0;
    }

    protected function getComments(): array
    {
        return PositiveComment::all()->pluck('id')->toArray();
    }

    protected function shouldComment(): bool
    {
        return true;
    }

    protected function comment(): ?PositiveComment
    {
        return PositiveComment::find($this->selectComment());
    }
}
