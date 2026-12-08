<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Reminder extends Model
{
    // Tabel antrean pengingat otomatis (Penyiraman, Pemupukan, Panen) untuk tanaman siswa
    protected $fillable = [
        'user_plant_id',
        'reminder_date',
        'type',
        'message',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'reminder_date' => 'date',
        ];
    }

    public function userPlant(): BelongsTo
    {
        return $this->belongsTo(UserPlant::class, 'user_plant_id');
    }
}
