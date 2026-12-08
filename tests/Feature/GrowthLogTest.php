<?php

namespace Tests\Feature;

use App\Models\Plant;
use App\Models\PlantCategory;
use App\Models\User;
use App\Models\UserPlant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class GrowthLogTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_can_record_growth_log_and_sync_plant_status(): void
    {
        $student = User::create([
            'name' => 'Siswa Tumbuh',
            'email' => 'tumbuh@petik.sch.id',
            'password' => Hash::make('password123'),
            'role' => 'user',
        ]);

        $category = PlantCategory::create(['name' => 'Sayuran Daun']);
        $plant = Plant::create([
            'category_id' => $category->id,
            'name' => 'Bayam Hijau',
            'description' => 'Sehat.',
            'water_interval' => 1,
            'harvest_days' => 28,
            'light_requirement' => 'Penuh',
            'difficulty_level' => 'Mudah',
        ]);

        $userPlant = UserPlant::create([
            'user_id' => $student->id,
            'plant_id' => $plant->id,
            'custom_name' => 'Bayam Pot 1',
            'planting_date' => today()->subDays(7)->toDateString(),
            'next_watering' => today()->toDateString(),
            'estimated_harvest' => today()->addDays(21)->toDateString(),
            'planting_medium' => 'Polybag',
            'status' => 'Semai',
        ]);

        $this->actingAs($student)
            ->post("/my-plants/{$userPlant->id}/growth-logs", [
                'log_date' => today()->toDateString(),
                'height_cm' => 14.5,
                'leaf_count' => 10,
                'health_condition' => 'Sangat Subur',
                'growth_stage' => 'Vegetatif',
                'notes' => 'Batang kokoh.',
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertDatabaseHas('growth_logs', [
            'user_plant_id' => $userPlant->id,
            'leaf_count' => 10,
            'health_condition' => 'Sangat Subur',
            'growth_stage' => 'Vegetatif',
        ]);

        // Status tanaman otomatis berubah menjadi Vegetatif
        $this->assertEquals('Vegetatif', $userPlant->fresh()->status);

        // Halaman detail menampilkan canvas Chart.js
        $this->actingAs($student)
            ->get("/my-plants/{$userPlant->id}")
            ->assertStatus(200)
            ->assertSee('id="growthChart"', false);
    }

    public function test_growth_log_rejects_date_before_planting_date(): void
    {
        $student = User::create([
            'name' => 'Siswa Tanggal',
            'email' => 'tanggal@petik.sch.id',
            'password' => Hash::make('password123'),
            'role' => 'user',
        ]);

        $category = PlantCategory::create(['name' => 'Herbal']);
        $plant = Plant::create([
            'category_id' => $category->id,
            'name' => 'Kemangi',
            'description' => 'Harum.',
            'water_interval' => 1,
            'harvest_days' => 30,
            'light_requirement' => 'Penuh',
            'difficulty_level' => 'Mudah',
        ]);

        $userPlant = UserPlant::create([
            'user_id' => $student->id,
            'plant_id' => $plant->id,
            'custom_name' => 'Kemangi 1',
            'planting_date' => today()->subDays(3)->toDateString(),
            'next_watering' => today()->toDateString(),
            'estimated_harvest' => today()->addDays(27)->toDateString(),
            'planting_medium' => 'Polybag',
            'status' => 'Semai',
        ]);

        $this->actingAs($student)
            ->from("/my-plants/{$userPlant->id}")
            ->post("/my-plants/{$userPlant->id}/growth-logs", [
                'log_date' => today()->subDays(10)->toDateString(),
                'health_condition' => 'Normal',
                'growth_stage' => 'Semai',
            ])
            ->assertRedirect("/my-plants/{$userPlant->id}")
            ->assertSessionHasErrors('log_date');
    }
}
