<?php

namespace Database\Seeders;

use App\Models\PlantSupply;
use Illuminate\Database\Seeder;

class PlantSupplySeeder extends Seeder
{
    // Mengisi data awal inventaris bahan budidaya kebun sekolah
    public function run(): void
    {
        $supplies = [
            [
                'name' => 'Pupuk NPK Mutiara 16-16-16',
                'category' => 'Pupuk',
                'unit' => 'gram',
                'stock_qty' => 2000,
                'min_stock' => 500,
                'price_per_unit' => 50,
                'description' => 'Pupuk majemuk untuk merangsang pertumbuhan akar, batang, dan daun.',
            ],
            [
                'name' => 'Pupuk Kompos Organik',
                'category' => 'Pupuk',
                'unit' => 'kg',
                'stock_qty' => 50,
                'min_stock' => 10,
                'price_per_unit' => 8000,
                'description' => 'Campuran pupuk organik matang untuk memperbaiki struktur tanah.',
            ],
            [
                'name' => 'Pestisida Nabati Ekstrak Bawang',
                'category' => 'Pestisida',
                'unit' => 'ml',
                'stock_qty' => 1000,
                'min_stock' => 200,
                'price_per_unit' => 30,
                'description' => 'Semprotan alami untuk mengendalikan kutu daun dan ulat.',
            ],
            [
                'name' => 'Media Tanam Cocopeat',
                'category' => 'Media Tanam',
                'unit' => 'kg',
                'stock_qty' => 30,
                'min_stock' => 5,
                'price_per_unit' => 10000,
                'description' => 'Serbuk sabut kelapa penahan kelembapan untuk semai dan polybag.',
            ],
            [
                'name' => 'Polybag Ukuran 25x25 cm',
                'category' => 'Alat',
                'unit' => 'pcs',
                'stock_qty' => 15,
                'min_stock' => 20,
                'price_per_unit' => 500,
                'description' => 'Wadah tanam standar praktik siswa (stok awal di bawah batas minimum sebagai contoh alert).',
            ],
        ];

        foreach ($supplies as $item) {
            PlantSupply::updateOrCreate(
                ['name' => $item['name']],
                $item
            );
        }
    }
}
