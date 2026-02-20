<?php

namespace App\Networks\Linkedin\Models;

use App\Enums\ActionType;
use App\Traits\HasOrders;
use App\Traits\HasPromotable;

class LinkedinAction extends LinkedinAccountAbstractAction
{
    use HasOrders;
    use HasPromotable;

    public $timestamps = false;

    protected $fillable = [
        'linkedin_account_id',
        'should_follow_company',
        'should_follow_profile',
        'should_react',
    ];

    protected $casts = [
        'should_follow_company' => 'boolean',
        'should_follow_profile' => 'boolean',
        'should_react' => 'boolean',
    ];

    public function getType(): ActionType
    {
        return ActionType::linkedin;
    }
}
