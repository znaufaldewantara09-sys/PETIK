<?php

namespace Database\Seeders;

use App\Models\Plant;
use App\Models\PlantCategory;
use Illuminate\Database\Seeder;

class PlantSeeder extends Seeder
{
    // Mengisi data awal varietas tanaman rujukan beserta syarat tumbuhnya
    public function run(): void
    {
        // Ambil ID kategori berdasarkan nama agar relasi category_id valid
        $categories = PlantCategory::pluck('id', 'name');

        $plants = [
            [
                'category' => 'Sayuran Daun',
                'name' => 'Kangkung Darat',
                'description' => 'Sayuran daun cepat panen yang mudah dibudidayakan di polybag maupun bedengan sekolah.',
                'water_interval' => 1,
                'harvest_days' => 25,
                'light_requirement' => 'Sinar matahari penuh (6 sampai 8 jam)',
                'temperature' => '24 - 32 C',
                'difficulty_level' => 'Mudah',
            ],
            [
                'category' => 'Sayuran Daun',
                'name' => 'Bayam Hijau',
                'description' => 'Sayuran daun kaya zat besi yang cocok untuk praktik budidaya jangka pendek siswa.',
                'water_interval' => 1,
                'harvest_days' => 28,
                'light_requirement' => 'Sinar matahari penuh',
                'temperature' => '22 - 30 C',
                'difficulty_level' => 'Mudah',
            ],
            [
                'category' => 'Sayuran Daun',
                'name' => 'Selada Keriting',
                'description' => 'Cocok untuk sistem hidroponik maupun pot dengan media tanam gembur.',
                'water_interval' => 1,
                'harvest_days' => 35,
                'light_requirement' => 'Cahaya penuh hingga teduh parsial',
                'temperature' => '18 - 26 C',
                'difficulty_level' => 'Sedang',
            ],
            [
                'category' => 'Sayuran Buah',
                'name' => 'Tomat Cherry',
                'description' => 'Varietas tomat berukuran kecil yang produktif dan membutuhkan ajir penopang batang.',
                'water_interval' => 2,
                'harvest_days' => 65,
                'light_requirement' => 'Sinar matahari penuh (minimal 6 jam)',
                'temperature' => '20 - 28 C',
                'difficulty_level' => 'Sedang',
            ],
            [
                'category' => 'Sayuran Buah',
                'name' => 'Cabai Rawit',
                'description' => 'Tanaman buah tahan panas dengan masa panen bertahap dan nilai jual tinggi.',
                'water_interval' => 2,
                'harvest_days' => 75,
                'light_requirement' => 'Sinar matahari penuh',
                'temperature' => '24 - 32 C',
                'difficulty_level' => 'Sulit',
            ],
            [
                'category' => 'Herbal & Obat',
                'name' => 'Kemangi',
                'description' => 'Tanaman aromatik yang cepat bertunas kembali setelah dipangkas secara rutin.',
                'water_interval' => 1,
                'harvest_days' => 30,
                'light_requirement' => 'Sinar matahari penuh',
                'temperature' => '22 - 30 C',
                'difficulty_level' => 'Mudah',
            ],
            [
                'category' => 'Herbal & Obat',
                'name' => 'Jahe Merah',
                'description' => 'Tanaman rimpang toga yang membutuhkan media tanam gembur dan drainase baik.',
                'water_interval' => 3,
                'harvest_days' => 180,
                'light_requirement' => 'Teduh parsial',
                'temperature' => '25 - 30 C',
                'difficulty_level' => 'Sedang',
            ],
            [
                'category' => 'Tanaman Hias',
                'name' => 'Monstera Deliciosa',
                'description' => 'Tanaman hias daun berlubang yang cocok untuk area koridor kelas dan program Adiwiyata.',
                'water_interval' => 3,
                'harvest_days' => 90,
                'light_requirement' => 'Cahaya tidak langsung',
                'temperature' => '20 - 30 C',
                'difficulty_level' => 'Mudah',
            ],
        ];

        foreach ($plants as $item) {
            $categoryId = $categories[$item['category']] ?? null;
            if (! $categoryId) {
                continue;
            }

            Plant::updateOrCreate(
                ['name' => $item['name']],
                [
                    'category_id' => $categoryId,
                    'description' => $item['description'],
                    'water_interval' => $item['water_interval'],
                    'harvest_days' => $item['harvest_days'],
                    'light_requirement' => $item['light_requirement'],
                    'temperature' => $item['temperature'],
                    'difficulty_level' => $item['difficulty_level'],
                ]
            );
        }
    }
}
