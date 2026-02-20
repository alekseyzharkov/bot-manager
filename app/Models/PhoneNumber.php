<?php

namespace App\Models;

use App\Networks\Google\Models\GoogleAccount;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

class PhoneNumber extends Model
{
    use HasFactory;

    protected $fillable = [
        'phone_number',
    ];

    public function googleAccounts(): MorphToMany
    {
        return $this->morphedByMany(GoogleAccount::class, 'phonable');
    }
}
