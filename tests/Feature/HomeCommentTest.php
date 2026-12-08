<?php

namespace Tests\Feature;

use App\Models\Comment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomeCommentTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_renders_and_shows_empty_comment_state(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Belum ada komentar.');
        $response->assertSee('Tanam lebih berencana, panen lebih tepat waktu.');
    }

    public function test_comment_validation_rejects_empty_fields(): void
    {
        $response = $this->from('/#komentar')->post('/comments', [
            'author_name' => '',
            'author_role' => 'Siswa',
            'message'     => '',
        ]);

        $response->assertRedirect('/#komentar');
        $response->assertSessionHasErrors(['author_name', 'message']);
    }

    public function test_visitor_can_submit_comment_and_see_it_on_home_page(): void
    {
        $response = $this->post('/comments', [
            'author_name' => 'Siti Aminah',
            'author_role' => 'Siswa',
            'message'     => 'Tampilan sekarang lebih nyaman dibaca dan jadwal siramnya jelas.',
        ]);

        $response->assertRedirect(url('/#komentar'));
        $response->assertSessionHas('comment_success');

        $this->assertDatabaseHas('comments', [
            'author_name' => 'Siti Aminah',
            'author_role' => 'Siswa',
        ]);

        $home = $this->get('/');
        $home->assertStatus(200);
        $home->assertSee('Siti Aminah');
        $home->assertSee('Tampilan sekarang lebih nyaman dibaca dan jadwal siramnya jelas.');
    }
}