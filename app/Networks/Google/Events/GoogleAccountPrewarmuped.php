<?php

namespace App\Networks\Google\Events;

use App\Networks\Google\Models\GoogleAccount;
use Illuminate\Queue\SerializesModels;

class GoogleAccountPrewarmuped
{
    use SerializesModels;

    public function __construct(public GoogleAccount $googleAccount)
    {
    }
}
