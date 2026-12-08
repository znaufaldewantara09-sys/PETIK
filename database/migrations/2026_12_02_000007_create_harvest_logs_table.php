<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Membuat tabel pencatatan realisasi panen dan evaluasi ketepatan waktu panen
    public function up(): void
    {
        Schema::create('harvest_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_plant_id')->constrained('user_plants')->cascadeOnDelete();
            $table->date('harvest_date');
            $table->decimal('yield_quantity', 8, 2);
            $table->enum('unit', ['kg', 'gram', 'ikat', 'buah', 'batang']);
            $table->enum('quality_rating', ['Grade A', 'Grade B', 'Grade C']);
            $table->integer('days_from_planting');
            $table->enum('harvest_accuracy', ['Tepat Waktu', 'Lebih Cepat', 'Terlambat']);
            $table->text('notes')->nullable();
            $table->string('photo')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('harvest_logs');
    }
};
