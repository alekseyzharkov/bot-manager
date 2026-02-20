<?php

namespace App\Managers;

use App\Managers\Abstracts\AbstractCommentManager;
use App\Models\AbstractComment;
use App\Models\CustomComment;
use App\Models\Order;

class CustomCommentManager extends AbstractCommentManager
{
    public function create(string $commentText, Order $order): AbstractComment
    {
        /** @var CustomComment $customComment */
        $customComment = CustomComment::firstOrCreate([
            'comment' => $commentText,
        ]);

        $this->attachComment($order, $customComment);

        return $customComment;
    }
}
