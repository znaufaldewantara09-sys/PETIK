<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Membuat tabel daftar tanaman budidaya milik masing-masing siswa
    public function up(): void
    {
        Schema::create('user_plants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('plant_id')->constrained('plants')->restrictOnDelete();
            $table->string('custom_name')->nullable();
            $table->date('planting_date');
            $table->date('last_watered')->nullable();
            $table->date('next_watering')->nullable();
            $table->date('estimated_harvest');
            $table->string('planting_medium', 100);
            $table->enum('status', ['Semai', 'Vegetatif', 'Berbunga', 'Siap Panen', 'Selesai', 'Gagal'])->default('Semai');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_plants');
    }
};
