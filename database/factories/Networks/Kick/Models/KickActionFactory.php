<?php

namespace Database\Factories\Networks\Kick\Models;

use App\Models\Order;
use App\Networks\Kick\Models\KickAccount;
use App\Networks\Kick\Models\KickAction;
use App\Networks\Kick\Models\KickChannel;
use Illuminate\Database\Eloquent\Factories\Factory;

class KickActionFactory extends Factory
{
    protected $model = KickAction::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'kick_account_id' => KickAccount::factory(),
            'should_subscribe' => true,
            'should_comment' => false,
            'should_like' => false,
        ];
    }

    public function kickChannelPromotable()
    {
        return $this->for(KickChannel::factory(), 'promotable');
    }

    public function kickSubscribersOrder()
    {
        return $this->for(Order::factory()->kickChannelPromotable(), 'orderable');
    }
}
