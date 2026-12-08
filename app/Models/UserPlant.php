<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class UserPlant extends Model
{
    // Kolom yang boleh diisi secara massal (mass assignment)
    protected $fillable = [
        'user_id',
        'plant_id',
        'custom_name',
        'planting_date',
        'last_watered',
        'next_watering',
        'estimated_harvest',
        'planting_medium',
        'status',
        'notes',
    ];

    // Ubah kolom tanggal menjadi objek Carbon agar mudah dihitung selisih harinya
    protected function casts(): array
    {
        return [
            'planting_date' => 'date',
            'last_watered' => 'date',
            'next_watering' => 'date',
            'estimated_harvest' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function plant(): BelongsTo
    {
        return $this->belongsTo(Plant::class, 'plant_id');
    }

    public function reminders(): HasMany
    {
        return $this->hasMany(Reminder::class, 'user_plant_id');
    }

    public function careLogs(): HasMany
    {
        return $this->hasMany(CareLog::class, 'user_plant_id');
    }

    public function growthLogs(): HasMany
    {
        return $this->hasMany(GrowthLog::class, 'user_plant_id');
    }

    public function harvestLogs(): HasMany
    {
        return $this->hasMany(HarvestLog::class, 'user_plant_id');
    }
}
