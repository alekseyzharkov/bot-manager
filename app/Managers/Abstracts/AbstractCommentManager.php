<?php

namespace App\Managers\Abstracts;

use App\Models\AbstractComment;
use App\Models\Order;

abstract class AbstractCommentManager
{
    protected function attachComment(Order $order, AbstractComment $comment)
    {
        if (!$order->comments->contains($comment)) {
            $order->comments()->attach($comment);
        }
    }
}
