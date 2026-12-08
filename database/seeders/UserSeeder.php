<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    // Mengisi data akun awal Admin (Guru) dan User (Siswa)
    public function run(): void
    {
        $users = [
            [
                'name' => 'Guru Pembina PETIK',
                'email' => 'admin@petik.sch.id',
                'password' => Hash::make('password123'),
                'role' => 'admin',
            ],
            [
                'name' => 'Raka Pratama',
                'email' => 'siswa@petik.sch.id',
                'password' => Hash::make('password123'),
                'role' => 'user',
            ],
            [
                'name' => 'Siti Aminah',
                'email' => 'siti@petik.sch.id',
                'password' => Hash::make('password123'),
                'role' => 'user',
            ],
        ];

        foreach ($users as $data) {
            // updateOrCreate agar seeder aman dijalankan berulang tanpa error duplikat email
            User::updateOrCreate(
                ['email' => $data['email']],
                $data
            );
        }
    }
}
