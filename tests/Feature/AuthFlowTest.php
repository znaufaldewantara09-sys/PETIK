<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_and_register_pages_render(): void
    {
        $this->get('/login')->assertStatus(200)->assertSee('Masuk ke Akun');
        $this->get('/register')->assertStatus(200)->assertSee('Daftar Akun Siswa');
    }

    public function test_student_can_register_and_access_user_dashboard_only(): void
    {
        $response = $this->post('/register', [
            'name' => 'Budi Santoso',
            'email' => 'budi@smkwikrama.sch.id',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'budi@smkwikrama.sch.id',
            'role' => 'user',
        ]);

        $this->get('/dashboard')->assertStatus(200)->assertSee('Budi Santoso');
        $this->get('/admin/dashboard')->assertStatus(403);
    }

    public function test_admin_login_redirects_to_admin_dashboard_and_blocks_user_dashboard(): void
    {
        $admin = User::create([
            'name' => 'Guru Pembina',
            'email' => 'guru@smkwikrama.sch.id',
            'password' => Hash::make('rahasia123'),
            'role' => 'admin',
        ]);

        $response = $this->post('/login', [
            'email' => $admin->email,
            'password' => 'rahasia123',
        ]);

        $response->assertRedirect('/admin/dashboard');
        $this->get('/admin/dashboard')->assertStatus(200)->assertSee('Guru Pembina');
        $this->get('/dashboard')->assertStatus(403);
    }

    public function test_invalid_login_shows_error(): void
    {
        User::create([
            'name' => 'Siswa Uji',
            'email' => 'siswa@smkwikrama.sch.id',
            'password' => Hash::make('benar1234'),
            'role' => 'user',
        ]);

        $response = $this->from('/login')->post('/login', [
            'email' => 'siswa@smkwikrama.sch.id',
            'password' => 'salah1234',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_authenticated_user_can_logout(): void
    {
        $user = User::create([
            'name' => 'Siswa Keluar',
            'email' => 'keluar@smkwikrama.sch.id',
            'password' => Hash::make('password123'),
            'role' => 'user',
        ]);

        $this->actingAs($user)
            ->post('/logout')
            ->assertRedirect('/login');

        $this->assertGuest();
    }
}
