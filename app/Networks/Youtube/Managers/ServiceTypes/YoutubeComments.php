<?php

namespace App\Networks\Youtube\Managers\ServiceTypes;

use App\Models\CustomComment;
use App\Models\Promotable;
use App\Models\Service;

class YoutubeComments extends YoutubeVideoServiceTypeManager
{
    protected const LIKE_CHANCE = 0.5;

    public function manageOrderOptions(): void
    {
        $this->createCustomComments(data_get($this->order->options, 'comments'));
    }

    public function promotableOrderQuantity(Service $service, Promotable $promotable): int
    {
        return 0;
    }

    protected function shouldComment(): bool
    {
        return true;
    }

    protected function comment(): ?CustomComment
    {
        return CustomComment::find($this->selectComment());
    }
}
