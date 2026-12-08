<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SupplyUsage extends Model
{
    // Tabel penghubung (pivot) antara care_logs dan plant_supplies untuk mencatat bahan terpakai
    protected $fillable = [
        'care_log_id',
        'supply_id',
        'qty_used',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'qty_used' => 'decimal:2',
        ];
    }

    public function careLog(): BelongsTo
    {
        return $this->belongsTo(CareLog::class, 'care_log_id');
    }

    public function supply(): BelongsTo
    {
        return $this->belongsTo(PlantSupply::class, 'supply_id');
    }
}
