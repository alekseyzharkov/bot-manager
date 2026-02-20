<?php

namespace App\Networks\Trustpilot\Models;

use App\Models\Promotable;

class TrustpilotCompany extends Promotable
{
    public $fillable = [
        'trustpilot_company_name',
    ];
}
