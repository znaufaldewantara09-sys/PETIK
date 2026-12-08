<?php

namespace Tests\Feature;

use App\Models\Plant;
use App\Models\PlantCategory;
use App\Models\Reminder;
use App\Models\User;
use App\Models\UserPlant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class HarvestAndQrTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_can_record_harvest_with_accuracy_evaluation_and_close_cycle(): void
    {
        $student = User::create([
            'name' => 'Siswa Panen',
            'email' => 'panen@petik.sch.id',
            'password' => Hash::make('password123'),
            'role' => 'user',
        ]);

        $category = PlantCategory::create(['name' => 'Sayuran Daun']);
        $plant = Plant::create([
            'category_id' => $category->id,
            'name' => 'Kangkung Darat',
            'description' => 'Segar.',
            'water_interval' => 1,
            'harvest_days' => 25,
            'light_requirement' => 'Penuh',
            'difficulty_level' => 'Mudah',
        ]);

        // Ditanam 25 hari lalu -> panen hari ini harus berstatus "Tepat Waktu"
        $userPlant = UserPlant::create([
            'user_id' => $student->id,
            'plant_id' => $plant->id,
            'custom_name' => 'Kangkung Panen',
            'planting_date' => today()->subDays(25)->toDateString(),
            'next_watering' => today()->toDateString(),
            'estimated_harvest' => today()->toDateString(),
            'planting_medium' => 'Polybag',
            'status' => 'Vegetatif',
        ]);

        $pendingReminder = Reminder::create([
            'user_plant_id' => $userPlant->id,
            'reminder_date' => today()->toDateString(),
            'type' => 'Penyiraman',
            'message' => 'Siram',
            'status' => 'Pending',
        ]);

        $this->actingAs($student)
            ->post("/my-plants/{$userPlant->id}/harvest-logs", [
                'harvest_date' => today()->toDateString(),
                'yield_quantity' => 350,
                'unit' => 'gram',
                'quality_rating' => 'Grade A',
                'notes' => 'Daun lebar dan segar.',
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertDatabaseHas('harvest_logs', [
            'user_plant_id' => $userPlant->id,
            'days_from_planting' => 25,
            'harvest_accuracy' => 'Tepat Waktu',
            'quality_rating' => 'Grade A',
        ]);

        $this->assertEquals('Selesai', $userPlant->fresh()->status);
        $this->assertEquals('Selesai', $pendingReminder->fresh()->status);

        // Tidak boleh panen dua kali
        $this->actingAs($student)
            ->post("/my-plants/{$userPlant->id}/harvest-logs", [
                'harvest_date' => today()->toDateString(),
                'yield_quantity' => 100,
                'unit' => 'gram',
                'quality_rating' => 'Grade B',
            ])
            ->assertSessionHas('error');
    }

    public function test_student_can_view_qr_code_label_for_own_plant(): void
    {
        $student = User::create([
            'name' => 'Siswa QR',
            'email' => 'qr@petik.sch.id',
            'password' => Hash::make('password123'),
            'role' => 'user',
        ]);

        $category = PlantCategory::create(['name' => 'Sayuran Buah']);
        $plant = Plant::create([
            'category_id' => $category->id,
            'name' => 'Tomat Cherry',
            'description' => 'Manis.',
            'water_interval' => 2,
            'harvest_days' => 65,
            'light_requirement' => 'Penuh',
            'difficulty_level' => 'Sedang',
        ]);

        $userPlant = UserPlant::create([
            'user_id' => $student->id,
            'plant_id' => $plant->id,
            'custom_name' => 'Tomat Pot QR',
            'planting_date' => today()->toDateString(),
            'next_watering' => today()->addDays(2)->toDateString(),
            'estimated_harvest' => today()->addDays(65)->toDateString(),
            'planting_medium' => 'Polybag',
            'status' => 'Semai',
        ]);

        $this->actingAs($student)
            ->get("/my-plants/{$userPlant->id}/qr-code")
            ->assertStatus(200)
            ->assertSee('Tomat Pot QR')
            ->assertSee('<svg', false);
    }
}
