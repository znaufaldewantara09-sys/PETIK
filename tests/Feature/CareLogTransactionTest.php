<?php

namespace Tests\Feature;

use App\Models\Plant;
use App\Models\PlantCategory;
use App\Models\PlantSupply;
use App\Models\Reminder;
use App\Models\User;
use App\Models\UserPlant;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CareLogTransactionTest extends TestCase
{
    use RefreshDatabase;

    public function test_care_log_executes_5_table_atomic_transaction(): void
    {
        $student = User::create([
            'name' => 'Siswa Rawat',
            'email' => 'rawat@petik.sch.id',
            'password' => Hash::make('password123'),
            'role' => 'user',
        ]);

        $category = PlantCategory::create(['name' => 'Sayuran Daun']);
        $plant = Plant::create([
            'category_id' => $category->id,
            'name' => 'Kangkung',
            'description' => 'Segar.',
            'water_interval' => 2,
            'harvest_days' => 25,
            'light_requirement' => 'Penuh',
            'difficulty_level' => 'Mudah',
        ]);

        $userPlant = UserPlant::create([
            'user_id' => $student->id,
            'plant_id' => $plant->id,
            'custom_name' => 'Kangkung A',
            'planting_date' => today()->subDays(2)->toDateString(),
            'next_watering' => today()->toDateString(),
            'estimated_harvest' => today()->addDays(23)->toDateString(),
            'planting_medium' => 'Polybag',
            'status' => 'Semai',
        ]);

        $oldReminder = Reminder::create([
            'user_plant_id' => $userPlant->id,
            'reminder_date' => today()->toDateString(),
            'type' => 'Penyiraman',
            'message' => 'Siram Kangkung A',
            'status' => 'Pending',
        ]);

        $supply = PlantSupply::create([
            'name' => 'NPK Mutiara',
            'category' => 'Pupuk',
            'unit' => 'gram',
            'stock_qty' => 200,
            'min_stock' => 50,
        ]);

        $actionDate = today()->toDateString();

        $this->actingAs($student)
            ->post("/my-plants/{$userPlant->id}/care-logs", [
                'action_type' => 'Siram',
                'action_date' => $actionDate,
                'amount_or_dose' => '250 ml air + 50g NPK',
                'supplies' => [
                    ['supply_id' => $supply->id, 'qty_used' => 50],
                ],
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        // 1. care_logs tersimpan
        $this->assertDatabaseHas('care_logs', [
            'user_plant_id' => $userPlant->id,
            'action_type' => 'Siram',
        ]);

        // 2. supply_usages tersimpan
        $this->assertDatabaseHas('supply_usages', [
            'supply_id' => $supply->id,
            'qty_used' => 50,
        ]);

        // 3. plant_supplies berkurang atomik (200 - 50 = 150)
        $this->assertEquals(150.00, (float) $supply->fresh()->stock_qty);

        // 4. user_plants terupdate last_watered & next_watering
        $userPlant->refresh();
        $this->assertEquals($actionDate, $userPlant->last_watered->toDateString());
        $this->assertEquals(
            Carbon::parse($actionDate)->addDays(2)->toDateString(),
            $userPlant->next_watering->toDateString()
        );

        // 5. reminder lama menjadi Selesai
        $this->assertEquals('Selesai', $oldReminder->fresh()->status);
    }

    public function test_care_log_rolls_back_completely_when_supply_stock_is_insufficient(): void
    {
        $student = User::create([
            'name' => 'Siswa Gagal Stok',
            'email' => 'stok@petik.sch.id',
            'password' => Hash::make('password123'),
            'role' => 'user',
        ]);

        $category = PlantCategory::create(['name' => 'Sayuran Buah']);
        $plant = Plant::create([
            'category_id' => $category->id,
            'name' => 'Tomat',
            'description' => 'Merah.',
            'water_interval' => 2,
            'harvest_days' => 65,
            'light_requirement' => 'Penuh',
            'difficulty_level' => 'Sedang',
        ]);

        $userPlant = UserPlant::create([
            'user_id' => $student->id,
            'plant_id' => $plant->id,
            'custom_name' => 'Tomat B',
            'planting_date' => today()->subDays(2)->toDateString(),
            'next_watering' => today()->toDateString(),
            'estimated_harvest' => today()->addDays(63)->toDateString(),
            'planting_medium' => 'Polybag',
            'status' => 'Semai',
        ]);

        $supply = PlantSupply::create([
            'name' => 'Kompos Terbatas',
            'category' => 'Pupuk',
            'unit' => 'kg',
            'stock_qty' => 5,
            'min_stock' => 2,
        ]);

        $this->actingAs($student)
            ->from("/my-plants/{$userPlant->id}")
            ->post("/my-plants/{$userPlant->id}/care-logs", [
                'action_type' => 'Siram',
                'action_date' => today()->toDateString(),
                'supplies' => [
                    ['supply_id' => $supply->id, 'qty_used' => 10], // Melebihi stok 5
                ],
            ])
            ->assertRedirect("/my-plants/{$userPlant->id}")
            ->assertSessionHas('error');

        // Pastikan seluruh tabel tidak berubah (rollback penuh)
        $this->assertDatabaseCount('care_logs', 0);
        $this->assertDatabaseCount('supply_usages', 0);
        $this->assertEquals(5.00, (float) $supply->fresh()->stock_qty);
        $this->assertNull($userPlant->fresh()->last_watered);
    }

    public function test_admin_can_restock_supply_and_student_is_blocked(): void
    {
        $admin = User::create([
            'name' => 'Admin Gudang',
            'email' => 'gudang@petik.sch.id',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);
        $student = User::create([
            'name' => 'Siswa Biasa',
            'email' => 'biasa@petik.sch.id',
            'password' => Hash::make('password123'),
            'role' => 'user',
        ]);

        $supply = PlantSupply::create([
            'name' => 'Polybag 25x25',
            'category' => 'Alat',
            'unit' => 'pcs',
            'stock_qty' => 10,
            'min_stock' => 20,
        ]);

        $this->actingAs($student)->get('/admin/supplies')->assertStatus(403);

        $this->actingAs($admin)
            ->post("/admin/supplies/{$supply->id}/restock", ['add_qty' => 30])
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertEquals(40.00, (float) $supply->fresh()->stock_qty);
    }
}
