<?php

namespace Tests\Feature;

use App\Models\Plant;
use App\Models\PlantCategory;
use App\Models\User;
use App\Models\UserPlant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ReportExportTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_can_download_own_pdf_journal_and_cannot_access_admin_reports(): void
    {
        $student = User::create([
            'name' => 'Siswa PDF',
            'email' => 'pdf@petik.sch.id',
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

        $userPlant = UserPlant::create([
            'user_id' => $student->id,
            'plant_id' => $plant->id,
            'custom_name' => 'Kangkung Jurnal',
            'planting_date' => today()->subDays(5)->toDateString(),
            'next_watering' => today()->toDateString(),
            'estimated_harvest' => today()->addDays(20)->toDateString(),
            'planting_medium' => 'Polybag',
            'status' => 'Vegetatif',
        ]);

        $pdfResponse = $this->actingAs($student)
            ->get("/my-plants/{$userPlant->id}/export-pdf");

        $pdfResponse->assertStatus(200);
        $this->assertStringContainsString('application/pdf', (string) $pdfResponse->headers->get('content-type'));

        // Siswa tidak boleh akses laporan admin
        $this->actingAs($student)->get('/admin/reports')->assertStatus(403);
    }

    public function test_admin_can_view_reports_and_export_excel_and_pdf(): void
    {
        $admin = User::create([
            'name' => 'Guru Laporan',
            'email' => 'laporan@petik.sch.id',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);
        $student = User::create([
            'name' => 'Siswa Contoh',
            'email' => 'contoh@petik.sch.id',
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

        UserPlant::create([
            'user_id' => $student->id,
            'plant_id' => $plant->id,
            'custom_name' => 'Tomat Rekap',
            'planting_date' => today()->toDateString(),
            'next_watering' => today()->addDays(2)->toDateString(),
            'estimated_harvest' => today()->addDays(65)->toDateString(),
            'planting_medium' => 'Polybag',
            'status' => 'Semai',
        ]);

        $this->actingAs($admin)
            ->get('/admin/reports')
            ->assertStatus(200)
            ->assertSee('Tomat Rekap');

        $excelResponse = $this->actingAs($admin)->get('/admin/reports/export-excel');
        $excelResponse->assertStatus(200);
        $this->assertStringContainsString('rekap-budidaya-petik.xlsx', (string) $excelResponse->headers->get('content-disposition'));

        $pdfResponse = $this->actingAs($admin)->get('/admin/reports/export-pdf');
        $pdfResponse->assertStatus(200);
        $this->assertStringContainsString('application/pdf', (string) $pdfResponse->headers->get('content-type'));
    }
}
