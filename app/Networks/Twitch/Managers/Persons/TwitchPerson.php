<?php

namespace App\Networks\Twitch\Managers\Persons;

use App\Managers\Persons\Person;
use App\Managers\Persons\Personable;

class TwitchPerson implements Personable
{
    public function __construct(public Person $person, public string $password)
    {
    }
}
