<?php

namespace Tests\Feature;

use App\Models\Plant;
use App\Models\PlantCategory;
use App\Models\User;
use App\Models\UserPlant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PlantCrudTest extends TestCase
{
    use RefreshDatabase;

    private function makeUser(string $role): User
    {
        return User::create([
            'name' => $role === 'admin' ? 'Guru Admin' : 'Siswa Biasa',
            'email' => $role . '@petik.sch.id',
            'password' => Hash::make('password123'),
            'role' => $role,
        ]);
    }

    public function test_student_cannot_access_admin_plants(): void
    {
        $student = $this->makeUser('user');

        $this->actingAs($student)
            ->get('/admin/plants')
            ->assertStatus(403);
    }

    public function test_admin_can_crud_plants_with_image_upload(): void
    {
        Storage::fake('public');
        $admin = $this->makeUser('admin');
        $category = PlantCategory::create(['name' => 'Sayuran Daun']);

        // Create
        $file = UploadedFile::fake()->image('kangkung.jpg', 400, 400);

        $this->actingAs($admin)
            ->post('/admin/plants', [
                'category_id' => $category->id,
                'name' => 'Kangkung Darat',
                'description' => 'Cepat tumbuh di polybag.',
                'water_interval' => 1,
                'harvest_days' => 25,
                'light_requirement' => 'Sinar penuh',
                'temperature' => '24 - 30 C',
                'difficulty_level' => 'Mudah',
                'image' => $file,
            ])
            ->assertRedirect('/admin/plants')
            ->assertSessionHas('success');

        $plant = Plant::where('name', 'Kangkung Darat')->firstOrFail();
        $this->assertNotNull($plant->image);
        Storage::disk('public')->assertExists($plant->image);

        // Read & Filter
        $this->actingAs($admin)
            ->get("/admin/plants?category_id={$category->id}&search=Kangkung")
            ->assertStatus(200)
            ->assertSee('Kangkung Darat');

        // Update
        $this->actingAs($admin)
            ->put("/admin/plants/{$plant->id}", [
                'category_id' => $category->id,
                'name' => 'Kangkung Organik',
                'description' => 'Diperbarui.',
                'water_interval' => 2,
                'harvest_days' => 28,
                'light_requirement' => 'Sinar penuh',
                'temperature' => '24 - 30 C',
                'difficulty_level' => 'Sedang',
            ])
            ->assertRedirect('/admin/plants');

        $this->assertDatabaseHas('plants', ['name' => 'Kangkung Organik']);

        // Delete
        $oldImage = $plant->image;
        $this->actingAs($admin)
            ->delete("/admin/plants/{$plant->id}")
            ->assertRedirect('/admin/plants');

        $this->assertDatabaseMissing('plants', ['id' => $plant->id]);
        Storage::disk('public')->assertMissing($oldImage);
    }

    public function test_cannot_delete_plant_currently_grown_by_student(): void
    {
        $admin = $this->makeUser('admin');
        $student = $this->makeUser('user');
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

        UserPlant::create([
            'user_id' => $student->id,
            'plant_id' => $plant->id,
            'planting_date' => now()->toDateString(),
            'estimated_harvest' => now()->addDays(65)->toDateString(),
            'planting_medium' => 'Polybag',
            'status' => 'Semai',
        ]);

        $this->actingAs($admin)
            ->from('/admin/plants')
            ->delete("/admin/plants/{$plant->id}")
            ->assertRedirect('/admin/plants')
            ->assertSessionHas('error');

        $this->assertDatabaseHas('plants', ['id' => $plant->id]);
    }
}
