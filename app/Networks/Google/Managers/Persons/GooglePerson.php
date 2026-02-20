<?php

namespace App\Networks\Google\Managers\Persons;

use App\Managers\Persons\Person;
use App\Managers\Persons\Personable;

class GooglePerson implements Personable
{
    public function __construct(public Person $person, public string $login, public string $password)
    {
    }
}
