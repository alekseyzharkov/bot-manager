<?php

namespace App\Networks\Kick\Managers\Persons;

use App\Managers\Persons\Person;
use App\Managers\Persons\Personable;

class KickPerson implements Personable
{
    public function __construct(public Person $person, public string $username, public string $password)
    {
    }
}
