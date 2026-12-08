<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HarvestLog extends Model
{
    // Tabel catatan realisasi panen dan hasil evaluasi ketepatan waktu panen
    protected $fillable = [
        'user_plant_id',
        'harvest_date',
        'yield_quantity',
        'unit',
        'quality_rating',
        'days_from_planting',
        'harvest_accuracy',
        'notes',
        'photo',
    ];

    protected function casts(): array
    {
        return [
            'harvest_date' => 'date',
            'yield_quantity' => 'decimal:2',
        ];
    }

    public function userPlant(): BelongsTo
    {
        return $this->belongsTo(UserPlant::class, 'user_plant_id');
    }
}