<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Membuat tabel jurnal pengukuran pertumbuhan fisik tanaman (tinggi & jumlah daun)
    public function up(): void
    {
        Schema::create('growth_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_plant_id')->constrained('user_plants')->cascadeOnDelete();
            $table->date('log_date');
            $table->decimal('height_cm', 6, 2)->nullable();
            $table->integer('leaf_count')->nullable();
            $table->enum('health_condition', ['Sangat Subur', 'Normal', 'Kerdil', 'Layu', 'Sakit'])->default('Normal');
            $table->enum('growth_stage', ['Semai', 'Vegetatif', 'Bunga', 'Pembuahan'])->default('Semai');
            $table->text('notes')->nullable();
            $table->string('photo')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('growth_logs');
    }
};
