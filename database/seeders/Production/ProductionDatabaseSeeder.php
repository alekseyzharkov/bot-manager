<?php

namespace Database\Seeders\Production;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use Illuminate\Database\Seeder;

class ProductionDatabaseSeeder extends Seeder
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
        $this->call(ProductionProxiesSeeder::class);
        $this->call(ProductionSettingsSeeder::class);
    }
}
