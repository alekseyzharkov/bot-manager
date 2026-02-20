<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Database\Seeders\Local\LocalDatabaseSeeder;
use Database\Seeders\Production\ProductionDatabaseSeeder;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        if (app()->environment() == 'local') {
            $this->call(LocalDatabaseSeeder::class);
        }
        if (app()->environment() == 'production') {
            $this->call(ProductionDatabaseSeeder::class);
        }
    }
}
