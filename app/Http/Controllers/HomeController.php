<?php

namespace App\Http\Controllers;

use App\Models\Comment;

class HomeController extends Controller
{
    // Menampilkan halaman utama (Landing Page) beserta 20 komentar terbaru dari database
    public function index()
    {
        $comments = Comment::latest()->take(20)->get();

        return view('welcome', compact('comments'));
    }
}
