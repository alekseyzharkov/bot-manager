<?php

namespace Database\Factories\Networks\Youtube\Models;

use App\Networks\Youtube\Models\YoutubeChannel;
use App\Networks\Youtube\Models\YoutubeVideo;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class YoutubeVideoFactory extends Factory
{
    protected $model = YoutubeVideo::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'youtube_video_id' => Str::random(12),
            'youtube_channel_id' => YoutubeChannel::factory(),
        ];
    }
}
