<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Default currency of Money instance
    |--------------------------------------------------------------------------
    |
    | One of USD, RUB
    |
    */
    'default_currency' => env('DEFAULT_CURRENCY', 'USD'),

    'currencies' => [

        'USD' => [
            'currency' => 'US Dollar',
            'minorUnit' => 6,
            'symbol' => '$',
        ],

        'RUB' => [
            'currency' => 'Ruble',
            'minorUnit' => 6,
            'symbol' => "\u{20BD}",
        ],

    ],

];
