<?php

namespace App\Networks\Youtube\Models;

use App\Enums\ActionType;
use App\Networks\Google\Models\GoogleAccountAbstractAction;
use App\Traits\HasComment;
use App\Traits\HasOrders;
use App\Traits\HasPromotable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class YoutubeAction extends GoogleAccountAbstractAction
{
    use HasFactory;
    use HasOrders;
    use HasPromotable;
    use HasComment;

    public $timestamps = false;

    protected $fillable = [
        'google_account_id',
        'should_find_by_keywords',
        'should_subscribe',
        'should_like',
        'should_enable_notify',
        'should_comment',
        'source',
        'enter_url',
        'enter_url_type',
        'watchtime_seconds',
    ];

    protected $casts = [
        'should_like' => 'boolean',
        'should_subscribe' => 'boolean',
        'should_enable_notify' => 'boolean',
        'should_comment' => 'boolean',
        'should_find_by_keywords' => 'boolean',
    ];

    protected $attributes = [
        'watchtime_seconds' => 0,
    ];

    public function getType(): ActionType
    {
        return ActionType::youtube;
    }
}
