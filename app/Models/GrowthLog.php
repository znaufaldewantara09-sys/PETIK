<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GrowthLog extends Model
{
    // Tabel jurnal pengukuran fisik mingguan (tinggi cm, jumlah daun, kondisi, fase)
    protected $fillable = [
        'user_plant_id',
        'log_date',
        'height_cm',
        'leaf_count',
        'health_condition',
        'growth_stage',
        'notes',
        'photo',
    ];

    protected function casts(): array
    {
        return [
            'log_date' => 'date',
            'height_cm' => 'decimal:2',
        ];
    }

    public function userPlant(): BelongsTo
    {
        return $this->belongsTo(UserPlant::class, 'user_plant_id');
    }
}
