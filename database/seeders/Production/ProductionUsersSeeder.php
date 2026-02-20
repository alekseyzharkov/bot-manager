<?php

namespace Database\Seeders\Production;

use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Seeder;

class ProductionUsersSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        if (!User::query()->where('email', 'sergey.muratov@onlinesup.com')->first()) {
            $user = new User();
            $user->name = 'Sergey';
            $user->email = 'sergey.muratov@onlinesup.com';
            $user->password = 'DSFkjl23498dsfdxfsd';
            $user->api_token = 'k60fcfgZdVax5iAiHdL3';
            $user->save();
        }
    }
}
