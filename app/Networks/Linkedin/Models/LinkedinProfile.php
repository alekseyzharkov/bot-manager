<?php

namespace App\Networks\Linkedin\Models;

use App\Models\Promotable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class LinkedinProfile extends Promotable
{
    use HasFactory;

    public $fillable = [
        'linkedin_profile_id',
    ];
}
