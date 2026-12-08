<?php

namespace Tests\Feature;

use App\Models\Plant;
use App\Models\PlantCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PlantCategoryTest extends TestCase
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

    public function test_student_cannot_access_admin_categories(): void
    {
        $student = $this->makeUser('user');

        $this->actingAs($student)
            ->get('/admin/categories')
            ->assertStatus(403);
    }

    public function test_admin_can_crud_plant_categories(): void
    {
        $admin = $this->makeUser('admin');

        // Create
        $this->actingAs($admin)
            ->post('/admin/categories', [
                'name' => 'Sayuran Akar',
                'description' => 'Wortel dan lobak.',
                'icon' => 'akar',
            ])
            ->assertRedirect('/admin/categories')
            ->assertSessionHas('success');

        $category = PlantCategory::where('name', 'Sayuran Akar')->firstOrFail();

        // Read & Search
        $this->actingAs($admin)
            ->get('/admin/categories?search=Akar')
            ->assertStatus(200)
            ->assertSee('Sayuran Akar');

        // Update
        $this->actingAs($admin)
            ->put("/admin/categories/{$category->id}", [
                'name' => 'Umbi & Akar',
                'description' => 'Wortel, lobak, kentang.',
                'icon' => 'umbi',
            ])
            ->assertRedirect('/admin/categories');

        $this->assertDatabaseHas('plant_categories', ['name' => 'Umbi & Akar']);

        // Delete
        $this->actingAs($admin)
            ->delete("/admin/categories/{$category->id}")
            ->assertRedirect('/admin/categories');

        $this->assertDatabaseMissing('plant_categories', ['id' => $category->id]);
    }

    public function test_cannot_delete_category_that_has_plants(): void
    {
        $admin = $this->makeUser('admin');
        $category = PlantCategory::create(['name' => 'Sayuran Daun']);

        Plant::create([
            'category_id' => $category->id,
            'name' => 'Kangkung',
            'description' => 'Mudah ditanam.',
            'water_interval' => 1,
            'harvest_days' => 25,
            'light_requirement' => 'Penuh',
            'difficulty_level' => 'Mudah',
        ]);

        $this->actingAs($admin)
            ->from('/admin/categories')
            ->delete("/admin/categories/{$category->id}")
            ->assertRedirect('/admin/categories')
            ->assertSessionHas('error');

        $this->assertDatabaseHas('plant_categories', ['id' => $category->id]);
    }
}
