<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            IndonesiaRegionSeeder::class,
            UserSeeder::class,
            DestinationSeeder::class,
            VehicleSeeder::class,
            OperationalDummySeeder::class,
        ]);
    }
}
