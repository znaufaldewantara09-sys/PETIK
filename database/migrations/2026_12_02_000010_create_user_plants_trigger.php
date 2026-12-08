<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    // Membuat MySQL Trigger untuk menyisipkan reminder penyiraman pertama secara otomatis
    // Trigger dijalankan langsung oleh database MySQL setiap kali ada INSERT baru ke tabel user_plants
    public function up(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::unprepared('DROP TRIGGER IF EXISTS trg_after_user_plants_insert');
            DB::unprepared("
                CREATE TRIGGER trg_after_user_plants_insert
                AFTER INSERT ON user_plants
                FOR EACH ROW
                BEGIN
                    INSERT INTO reminders (
                        user_plant_id,
                        reminder_date,
                        type,
                        message,
                        status,
                        created_at,
                        updated_at
                    ) VALUES (
                        NEW.id,
                        NEW.next_watering,
                        'Penyiraman',
                        CONCAT('Jadwal menyiram tanaman ', COALESCE(NEW.custom_name, 'budidaya Anda')),
                        'Pending',
                        NOW(),
                        NOW()
                    );
                END
            ");
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::unprepared('DROP TRIGGER IF EXISTS trg_after_user_plants_insert');
        }
    }
};
