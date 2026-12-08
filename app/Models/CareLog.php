<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CareLog extends Model
{
    protected $fillable = [
        'user_plant_id',
        'action_type',
        'action_date',
        'action_time',
        'amount_or_dose',
        'notes',
        'photo',
    ];

    protected function casts(): array
    {
        return [
            'action_date' => 'date',
        ];
    }

    public function userPlant(): BelongsTo
    {
        return $this->belongsTo(UserPlant::class, 'user_plant_id');
    }

    // Satu catatan perawatan bisa memakai beberapa bahan inventaris sekaligus
    public function supplyUsages(): HasMany
    {
        return $this->hasMany(SupplyUsage::class, 'care_log_id');
    }
}
