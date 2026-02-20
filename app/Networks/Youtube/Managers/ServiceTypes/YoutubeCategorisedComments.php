<?php

namespace App\Networks\Youtube\Managers\ServiceTypes;

use App\Enums\CommentCategory;
use App\Enums\CountryCode;
use App\Models\CategorisedComment;
use App\Models\Promotable;
use App\Models\Service;

class YoutubeCategorisedComments extends YoutubeVideoServiceTypeManager
{
    protected const LIKE_CHANCE = 0.8;

    private CommentCategory $commentCategory;
    private CountryCode $commentCountryCode;

    public function setCategory(CommentCategory $commentCategory): self
    {
        $this->commentCategory = $commentCategory;

        return $this;
    }

    public function setCountryCode(CountryCode $countryCode): self
    {
        $this->commentCountryCode = $countryCode;

        return $this;
    }

    public function promotableOrderQuantity(Service $service, Promotable $promotable): int
    {
        return 0;
    }

    protected function shouldComment(): bool
    {
        return true;
    }

    protected function getComments(): array
    {
        return CategorisedComment::query()
            ->where('category', $this->commentCategory)
            ->where('country_code', $this->commentCountryCode)
            ->inRandomOrder()
            ->pluck('id')->toArray();
    }

    protected function comment(): ?CategorisedComment
    {
        return CategorisedComment::find($this->selectComment());
    }
}
