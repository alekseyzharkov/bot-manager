<?php

namespace App\Models;

use App\Enums\CommentCategory;
use App\Enums\CountryCode;

class CategorisedComment extends AbstractComment
{
    public $timestamps = false;

    public $fillable = [
        'comment',
        'category',
        'country_code',
    ];

    protected $casts = [
        'category' => CommentCategory::class,
        'country_code' => CountryCode::class,
    ];
}
