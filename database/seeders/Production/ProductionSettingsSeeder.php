<?php

namespace Database\Seeders\Production;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class ProductionSettingsSeeder extends Seeder
{
    public const SETTINGS = [
        array(
            'key' => 'MAX_OPEN_JOBS_QUANTITY',
            'value' => 15000,
        ),
        [
            'key' => 'MAX_OPEN_ORDERS_QUANTITY',
            'value' => 100,
        ],
        [
            'key' => 'MAX_JOBS_PER_REQUEST',
            'value' => 1000,
        ],
        [
            'key' => 'MAX_JOBS_PER_PROFILE',
            'value' => 5,
        ],
        [
            'key' => 'JOB_TTL_MINUTES',
            'value' => 25,
        ],
        [
            'key' => 'DAILY_CREATE_GOOGLE_WARMUPS_QUANTITY',
            'value' => 200,
        ],
        [
            'key' => 'DAILY_CREATE_GOOGLE_ACCOUNTS_QUANTITY',
            'value' => 50,
        ],
        [
            'key' => 'DAILY_CREATE_KICK_ACCOUNTS_QUANTITY',
            'value' => 50,
        ],
        [
            'key' => 'DAILY_CREATE_RUTUBE_ACCOUNTS_QUANTITY',
            'value' => 50,
        ],
        [
            'key' => 'DAILY_CREATE_TWITCH_ACCOUNTS_QUANTITY',
            'value' => 0,
        ],
        [
            'key' => 'DAILY_CREATE_TWITTER_WARMUPS_QUANTITY',
            'value' => 300,
        ],
        [
            'key' => 'DAILY_CREATE_COINMARKETCAP_WARMUPS_QUANTITY',
            'value' => 100,
        ],
        [
            'key' => 'DAILY_CREATE_COINGECKO_WARMUPS_QUANTITY',
            'value' => 100,
        ],
        [
            'key' => 'DAILY_CREATE_TRIPADVISOR_ACCOUNTS_QUANTITY',
            'value' => 100,
        ],
    ];

    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        foreach (static::SETTINGS as $setting) {
            Setting::firstOrCreate(['key' => $setting['key']], $setting);
        }
    }
}
