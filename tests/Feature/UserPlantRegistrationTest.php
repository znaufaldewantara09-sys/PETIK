<?php

namespace Tests\Feature;

use App\Models\Plant;
use App\Models\PlantCategory;
use App\Models\User;
use App\Models\UserPlant;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserPlantRegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_can_browse_catalog_and_register_plant_with_auto_reminder(): void
    {
        $student = User::create([
            'name' => 'Siswa Tanam',
            'email' => 'tanam@petik.sch.id',
            'password' => Hash::make('password123'),
            'role' => 'user',
        ]);

        $category = PlantCategory::create(['name' => 'Sayuran Daun']);
        $plant = Plant::create([
            'category_id' => $category->id,
            'name' => 'Kangkung Darat',
            'description' => 'Cepat panen.',
            'water_interval' => 2,
            'harvest_days' => 25,
            'light_requirement' => 'Penuh',
            'difficulty_level' => 'Mudah',
        ]);

        $this->actingAs($student)
            ->get('/catalog')
            ->assertStatus(200)
            ->assertSee('Kangkung Darat');

        $plantingDate = today()->toDateString();

        $response = $this->actingAs($student)->post('/my-plants', [
            'plant_id' => $plant->id,
            'custom_name' => 'Kangkung Pot 1',
            'planting_date' => $plantingDate,
            'planting_medium' => 'Polybag',
            'notes' => 'Di dekat jendela.',
        ]);

        $userPlant = UserPlant::where('custom_name', 'Kangkung Pot 1')->firstOrFail();
        $response->assertRedirect(route('user-plants.show', $userPlant));

        $expectedWatering = Carbon::parse($plantingDate)->addDays(2)->toDateString();
        $expectedHarvest = Carbon::parse($plantingDate)->addDays(25)->toDateString();

        $this->assertEquals($expectedWatering, $userPlant->next_watering->toDateString());
        $this->assertEquals($expectedHarvest, $userPlant->estimated_harvest->toDateString());

        $this->assertDatabaseHas('reminders', [
            'user_plant_id' => $userPlant->id,
            'type' => 'Penyiraman',
            'status' => 'Pending',
        ]);
        $this->assertEquals($expectedWatering, $userPlant->reminders()->first()->reminder_date->toDateString());
    }

    public function test_other_student_cannot_view_or_delete_another_students_plant(): void
    {
        $owner = User::create([
            'name' => 'Pemilik',
            'email' => 'pemilik@petik.sch.id',
            'password' => Hash::make('password123'),
            'role' => 'user',
        ]);
        $intruder = User::create([
            'name' => 'Penyusup',
            'email' => 'penyusup@petik.sch.id',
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
            'user_id' => $owner->id,
            'plant_id' => $plant->id,
            'custom_name' => 'Kemangi Pribadi',
            'planting_date' => today()->toDateString(),
            'next_watering' => today()->addDay()->toDateString(),
            'estimated_harvest' => today()->addDays(30)->toDateString(),
            'planting_medium' => 'Polybag',
            'status' => 'Semai',
        ]);

        $this->actingAs($intruder)->get("/my-plants/{$userPlant->id}")->assertStatus(403);
        $this->actingAs($intruder)->delete("/my-plants/{$userPlant->id}")->assertStatus(403);
    }
}
