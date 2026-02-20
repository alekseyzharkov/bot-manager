<?php

namespace App\Events;

use App\Models\AndroidAccount;
use Illuminate\Queue\SerializesModels;

class AndroidAccountInitialised
{
    use SerializesModels;

    public function __construct(public AndroidAccount $androidAccount)
    {
    }
}
