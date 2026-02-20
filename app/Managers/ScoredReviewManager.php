<?php

namespace App\Managers;

use App\Managers\Abstracts\AbstractCommentManager;
use App\Models\AbstractComment;
use App\Models\Order;
use App\Models\ScoredReview;
use Carbon\Carbon;

class ScoredReviewManager extends AbstractCommentManager
{
    public function create(array $comment, Order $order, Carbon $date = null): AbstractComment
    {
        /** @var ScoredReview $scoredReview */
        $scoredReview = ScoredReview::create([
            'title' => data_get($comment, 'title'),
            'review' => $comment['comment'],
            'score' => $comment['score'],
            'date' => $date,
        ]);

        $this->attachComment($order, $scoredReview);

        return $scoredReview;
    }
}
