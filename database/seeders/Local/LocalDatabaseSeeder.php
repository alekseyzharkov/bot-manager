<?php

namespace Database\Seeders\Local;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Database\Seeders\Production\ProductionServicesSeeder;
use Database\Seeders\Production\ProductionUsersSeeder;
use Illuminate\Database\Seeder;

class LocalDatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $this->call(ProductionUsersSeeder::class);
        $this->call(ProductionServicesSeeder::class);
        $this->call(LocalProxiesSeeder::class);
    }
}
