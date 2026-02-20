<?php

namespace Database\Factories\Networks\Youtube\Models;

use App\Enums\EnterUrlType;
use App\Models\Order;
use App\Networks\Google\Models\GoogleAccount;
use App\Networks\Youtube\Models\YoutubeAction;
use App\Networks\Youtube\Models\YoutubeChannel;
use Illuminate\Database\Eloquent\Factories\Factory;

class YoutubeActionFactory extends Factory
{
    protected $model = YoutubeAction::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'should_subscribe' => true,
            'should_like' => true,
            'should_enable_notify' => true,
            'source' => true,
            'enter_url' => fake()->url,
            'enter_url_type' => EnterUrlType::videoPage->value,
            'google_account_id' => GoogleAccount::factory(),
        ];
    }

    public function youtubeChannelPromotable()
    {
        return $this->for(YoutubeChannel::factory(), 'promotable');
    }

    public function youtubeSubscribersOrder()
    {
        return $this->for(Order::factory()->youtubeChannelPromotable(), 'orderable');
    }
}
