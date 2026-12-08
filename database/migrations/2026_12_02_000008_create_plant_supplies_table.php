<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Membuat tabel master inventaris stok bahan budidaya kebun sekolah
    public function up(): void
    {
        Schema::create('plant_supplies', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->enum('category', ['Pupuk', 'Pestisida', 'Media Tanam', 'Bibit', 'Alat']);
            $table->string('unit', 50);
            $table->decimal('stock_qty', 10, 2)->default(0);
            $table->decimal('min_stock', 10, 2)->default(0);
            $table->decimal('price_per_unit', 12, 2)->nullable()->default(0);
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('plant_supplies');
    }
};
