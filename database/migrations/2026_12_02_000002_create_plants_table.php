<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Membuat tabel master varietas tanaman rujukan yang berelasi ke plant_categories
    public function up(): void
    {
        Schema::create('plants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('plant_categories')->restrictOnDelete();
            $table->string('name');
            $table->text('description');
            $table->integer('water_interval');
            $table->integer('harvest_days');
            $table->string('light_requirement');
            $table->string('temperature', 100)->nullable();
            $table->enum('difficulty_level', ['Mudah', 'Sedang', 'Sulit'])->default('Mudah');
            $table->string('image')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('plants');
    }
};
