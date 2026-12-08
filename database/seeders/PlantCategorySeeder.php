<?php

namespace Database\Seeders;

use App\Models\PlantCategory;
use Illuminate\Database\Seeder;

class PlantCategorySeeder extends Seeder
{
    // Mengisi 4 kategori tanaman awal (data master mandiri tanpa relasi FK)
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Sayuran Daun',
                'description' => 'Tanaman budidaya yang dipanen bagian daunnya seperti kangkung, bayam, dan selada.',
                'icon' => 'daun',
            ],
            [
                'name' => 'Sayuran Buah',
                'description' => 'Tanaman budidaya yang dipanen buahnya seperti tomat cherry, cabai, dan terong.',
                'icon' => 'buah',
            ],
            [
                'name' => 'Herbal & Obat',
                'description' => 'Tanaman obat keluarga dan bumbu dapur seperti kemangi, jahe, dan kunyit.',
                'icon' => 'herbal',
            ],
            [
                'name' => 'Tanaman Hias',
                'description' => 'Tanaman hias untuk penghijauan kelas dan program Adiwiyata sekolah.',
                'icon' => 'hias',
            ],
        ];

        foreach ($categories as $category) {
            PlantCategory::updateOrCreate(
                ['name' => $category['name']],
                $category
            );
        }
    }
}
