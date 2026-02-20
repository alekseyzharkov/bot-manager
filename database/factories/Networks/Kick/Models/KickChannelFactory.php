<?php

namespace Database\Factories\Networks\Kick\Models;

use App\Networks\Kick\Models\KickChannel;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class KickChannelFactory extends Factory
{
    protected $model = KickChannel::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'kick_channel_id' => Str::random(12),
        ];
    }
}
