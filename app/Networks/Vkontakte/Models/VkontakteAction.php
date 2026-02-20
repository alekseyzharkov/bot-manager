<?php

namespace App\Networks\Vkontakte\Models;

use App\Enums\ActionType;
use App\Traits\HasComment;
use App\Traits\HasOrders;
use App\Traits\HasPromotable;

class VkontakteAction extends VkontakteAccountAbstractAction
{
    use HasOrders;
    use HasPromotable;
    use HasComment;

    public $timestamps = false;

    protected $fillable = [
        'vkontakte_account_id',
        'should_subscribe_profile',
        'should_subscribe_group',
        'should_like',
        'should_repost',
        'should_comment',
    ];

    protected $casts = [
        'should_repost' => 'boolean',
        'should_like' => 'boolean',
        'should_subscribe_group' => 'boolean',
        'should_subscribe_profile' => 'boolean',
        'should_comment' => 'boolean',
    ];

    public function getType(): ActionType
    {
        return ActionType::vkontakte;
    }
}
