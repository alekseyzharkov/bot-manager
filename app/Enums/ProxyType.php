<?php

namespace App\Enums;

enum ProxyType: string
{
    case http = 'http';
    case socks5 = 'socks5';
}
