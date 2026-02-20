<?php

namespace App\Networks\Coinmarketcap\Models;

use App\Enums\ActionType;
use App\Traits\HasComment;
use App\Traits\HasOrders;
use App\Traits\HasPromotable;

class CoinmarketcapAction extends CoinmarketcapAccountAbstractAction
{
    use HasOrders;
    use HasPromotable;
    use HasComment;

    public $timestamps = false;

    protected $fillable = [
        'coinmarketcap_account_id',
        'should_add_to_watchlist',
        'should_follow',
        'should_like',
        'should_repost',
        'should_comment',
        'should_vote_positive',
        'should_vote_negative',
    ];

    protected $casts = [
        'should_add_to_watchlist' => 'boolean',
        'should_follow' => 'boolean',
        'should_like' => 'boolean',
        'should_repost' => 'boolean',
        'should_comment' => 'boolean',
        'should_vote_positive' => 'boolean',
        'should_vote_negative' => 'boolean',
    ];

    public function getType(): ActionType
    {
        return ActionType::coinmarketcap;
    }
}
