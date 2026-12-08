<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    // Menjalankan seluruh seeder utama aplikasi PETIK
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            PlantCategorySeeder::class,
            PlantSeeder::class,
            PlantSupplySeeder::class,
        ]);
    }
}
