<?php

namespace App\Models;

class ScoredReview extends AbstractComment
{
    public $fillable = [
        'title',
        'review',
        'score',
        'date',
    ];
}
