<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Membuat tabel pivot pencatatan pemakaian bahan inventaris pada setiap care_log
    public function up(): void
    {
        Schema::create('supply_usages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('care_log_id')->constrained('care_logs')->cascadeOnDelete();
            $table->foreignId('supply_id')->constrained('plant_supplies')->restrictOnDelete();
            $table->decimal('qty_used', 10, 2);
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('supply_usages');
    }
};
