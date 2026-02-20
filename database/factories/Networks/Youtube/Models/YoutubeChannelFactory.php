<?php

namespace Database\Factories\Networks\Youtube\Models;

use App\Networks\Youtube\Models\YoutubeChannel;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class YoutubeChannelFactory extends Factory
{
    protected $model = YoutubeChannel::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'youtube_channel_id' => Str::random(12),
            'upload_playlist_id' => fake()->numberBetween(1000, 100000),
        ];
    }
}
