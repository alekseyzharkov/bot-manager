<?php

namespace App\Networks\Twitter\Managers\Persons;

use App\Managers\Persons\Person;
use App\Managers\Persons\Personable;

class TwitterPerson implements Personable
{
    public function __construct(public Person $person, public string $login, public string $password)
    {
    }
}
