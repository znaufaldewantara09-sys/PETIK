<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    // Memvalidasi dan menyimpan komentar pengunjung dari halaman utama ke tabel comments
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'author_name' => 'required|string|min:2|max:100',
            'author_role' => 'required|in:Siswa,Guru,Pengunjung',
            'message'     => 'required|string|min:5|max:500',
        ], [
            'author_name.required' => 'Nama wajib diisi.',
            'author_name.min'      => 'Nama minimal 2 karakter.',
            'author_role.in'       => 'Peran yang dipilih tidak valid.',
            'message.required'     => 'Komentar wajib diisi.',
            'message.min'          => 'Komentar minimal 5 karakter.',
            'message.max'          => 'Komentar maksimal 500 karakter.',
        ]);

        Comment::create($validated);

        return redirect(url('/#komentar'))->with('comment_success', 'Komentar Anda berhasil ditambahkan.');
    }
}
