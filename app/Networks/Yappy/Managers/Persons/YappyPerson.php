<?php

namespace App\Networks\Yappy\Managers\Persons;

use App\Managers\Persons\Person;
use App\Managers\Persons\Personable;

class YappyPerson implements Personable
{
    public function __construct(public Person $person)
    {
    }
}
