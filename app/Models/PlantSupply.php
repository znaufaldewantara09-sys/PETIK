<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PlantSupply extends Model
{
    // Tabel master inventaris bahan budidaya sekolah (pupuk, pestisida, media tanam, bibit, alat)
    protected $fillable = [
        'name',
        'category',
        'unit',
        'stock_qty',
        'min_stock',
        'price_per_unit',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'stock_qty' => 'decimal:2',
            'min_stock' => 'decimal:2',
            'price_per_unit' => 'decimal:2',
        ];
    }

    public function supplyUsages(): HasMany
    {
        return $this->hasMany(SupplyUsage::class, 'supply_id');
    }
}
