<?php

namespace App\Events;

use App\Models\AbstractAccount;
use Illuminate\Queue\SerializesModels;

class AccountBanned
{
    use SerializesModels;

    public function __construct(public AbstractAccount $account)
    {
    }
}
