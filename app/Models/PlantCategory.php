<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PlantCategory extends Model
{
    // Tabel master mandiri tanpa foreign key untuk mengelompokkan varietas tanaman
    protected $fillable = [
        'name',
        'description',
        'icon',
    ];

    // Satu kategori memiliki banyak varietas tanaman (plants)
    public function plants(): HasMany
    {
        return $this->hasMany(Plant::class, 'category_id');
    }
}
