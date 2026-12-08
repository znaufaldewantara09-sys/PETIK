<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Membuat tabel antrean pengingat jadwal perawatan tanaman siswa
    public function up(): void
    {
        Schema::create('reminders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_plant_id')->constrained('user_plants')->cascadeOnDelete();
            $table->date('reminder_date');
            $table->enum('type', ['Penyiraman', 'Pemupukan', 'Panen'])->default('Penyiraman');
            $table->text('message');
            $table->enum('status', ['Pending', 'Selesai', 'Terlewat'])->default('Pending');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reminders');
    }
};
