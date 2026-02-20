<?php

namespace App\Networks\Youtube\Api\Resources;

use App\Http\Resources\Api\CommentResource;
use Illuminate\Http\Resources\Json\JsonResource;

class YoutubeActionResource extends JsonResource
{
    public function toArray($request)
    {
        $order = $this->resource->orders->first();
        $videoInfo = $this->resource->promotable->video_info;

        return [
            'id' => $this->resource->id,
            'should_like' => $this->resource->should_like,
            'should_subscribe' => $this->resource->should_subscribe,
            'should_enable_notify' => $this->resource->should_enable_notify,
            'should_comment' => $this->resource->should_comment,
            'should_find_by_keywords' => $this->resource->should_find_by_keywords,
            'order_keywords' => $this->resource->should_find_by_keywords
                ? explode(' ', collect(data_get($order->options, 'comments'))->first() ?? '')
                : null,
            'youtube_video_snippet' => $this->resource->should_find_by_keywords
                ? collect(data_get($videoInfo, 'snippet'))->only(['title', 'description', 'tags'])
                : null,
            'comment' => new CommentResource($this->resource->comment),
            'source' => $this->resource->source,
            'search_keyword' => $this->resource->search_keyword,
            'enter_url' => $this->resource->enter_url,
            'enter_url_type' => $this->resource->enter_url_type,
            'youtube_video_id' => data_get($videoInfo, 'id'),
            'order_url' => $order->url,
            'order_start_count' => $order->start_count,
        ];
    }
}
