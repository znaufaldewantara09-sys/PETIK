<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Membuat tabel riwayat tindakan perawatan harian (siram, pupuk, semprot, pangkas, ganti media)
    public function up(): void
    {
        Schema::create('care_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_plant_id')->constrained('user_plants')->cascadeOnDelete();
            $table->enum('action_type', ['Siram', 'Pupuk', 'Semprot', 'Pangkas', 'Ganti Media']);
            $table->date('action_date');
            $table->time('action_time')->nullable();
            $table->string('amount_or_dose', 100)->nullable();
            $table->text('notes')->nullable();
            $table->string('photo')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('care_logs');
    }
};
