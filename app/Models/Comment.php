<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    // Tabel komentar pengunjung pada halaman utama
    protected $fillable = [
        'author_name',
        'author_role',
        'message',
    ];
}
