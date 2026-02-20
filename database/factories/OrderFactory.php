<?php

namespace Database\Factories;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\Service;
use App\Models\User;
use App\Networks\Kick\Models\KickChannel;
use App\Networks\Youtube\Models\YoutubeChannel;
use Illuminate\Database\Eloquent\Factories\Factory;

class OrderFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Order::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'service_id' => fn() => Service::factory()->create()->id,
            'user_id' => fn() => User::factory()->create()->id,
            'url' => $this->faker->url,
            'price' => $this->faker->randomNumber(2),
            'quantity' => $this->faker->randomNumber(2),
            'current_quantity' => 0,
            'status' => OrderStatus::inProcess,
        ];
    }

    public function youtubeChannelPromotable()
    {
        return $this->for(YoutubeChannel::factory(), 'promotable');
    }

    public function kickChannelPromotable()
    {
        return $this->for(KickChannel::factory(), 'promotable');
    }
}
