<?php

namespace App\Networks\Trustpilot\Managers\Persons;

use App\Enums\CountryCode;
use App\Managers\Persons\Person;
use App\Managers\Persons\Personable;

class TrustpilotPerson implements Personable
{
    public function __construct(public Person $person, public string $displayName, CountryCode $countryCode)
    {
    }
}
