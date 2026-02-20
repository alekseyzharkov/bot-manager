<?php

namespace App\Networks\Youtube\Managers\Promotables;

use App\Networks\Youtube\Models\YoutubeChannel;
use Clickadilla\LaravelSocialProvider\Clients\SocialProviderClient;
use Clickadilla\LaravelSocialProvider\UrlParsers\Youtube\YoutubeChannelParser;
use Clickadilla\LaravelSocialProvider\UrlParsers\Youtube\YoutubeVideoParser;

class YoutubeManager
{
    protected string $youtubeVideoId;
    private string $youtubeChannelId;

    public function __construct(
        private readonly YoutubeVideoParser $youtubeVideoParser,
        private readonly YoutubeChannelParser $youtubeChannelParser,
        private readonly SocialProviderClient $socialProviderClient,
    ) {
    }

    protected function setUrl(string $url): self
    {
        $this->youtubeVideoId = $this->youtubeVideoParser->parseUrl($url);
        $this->youtubeChannelId = $this->youtubeChannelParser->parseUrl($url);

        return $this;
    }

    protected function youtubeChannel(): YoutubeChannel
    {
        $youtubeChannel = YoutubeChannel::where(['youtube_channel_id' => $this->youtubeChannelId])->first();
        if ($youtubeChannel) {
            return $youtubeChannel;
        }

        $channelInfo = $this->channelInfo();
        $youtubeChannel = new YoutubeChannel();
        $youtubeChannel->youtube_channel_id = $this->youtubeChannelId;
        $youtubeChannel->upload_playlist_id = $this->channelUploadPlaylistId($channelInfo);
        $youtubeChannel->custom_url = $this->channelCustomUrl($channelInfo);
        $youtubeChannel->save();

        return $youtubeChannel;
    }

    protected function videoInfo(): array
    {
        return collect(
            $this->socialProviderClient->youtube()->videosInfo([$this->youtubeVideoId])['videos_info']
        )->first();
    }

    private function channelUploadPlaylistId(array $channelInfo): string
    {
        return data_get($channelInfo, 'contentDetails.relatedPlaylists.uploads', '');
    }

    private function channelCustomUrl(array $channelInfo): string
    {
        return data_get($channelInfo, 'snippet.customUrl', '');
    }

    private function channelInfo(): array
    {
        return collect(
            $this->socialProviderClient->youtube()->channelsInfo([$this->youtubeChannelId])['channels_info']
        )->first();
    }
}
