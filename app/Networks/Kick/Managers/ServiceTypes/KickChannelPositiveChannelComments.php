<?php

namespace App\Networks\Kick\Managers\ServiceTypes;

use App\Models\AbstractComment;
use App\Models\PositiveComment;

class KickChannelPositiveChannelComments extends KickChannelComments
{
    public function manageOrderOptions(): void
    {
    }

    protected function getComments(): array
    {
        return PositiveComment::all()->pluck('id')->toArray();
    }

    protected function comment(): ?AbstractComment
    {
        return PositiveComment::find($this->selectComment());
    }
}
