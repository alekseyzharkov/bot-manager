<?php

namespace App\Networks\Linkedin\Models;

use App\Models\Promotable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class LinkedinCompany extends Promotable
{
    use HasFactory;

    public $fillable = [
        'linkedin_company_id',
    ];
}
