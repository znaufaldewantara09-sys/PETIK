<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Plant extends Model
{
    // Tabel master varietas tanaman rujukan beserta syarat tumbuhnya
    protected $fillable = [
        'category_id',
        'name',
        'description',
        'water_interval',
        'harvest_days',
        'light_requirement',
        'temperature',
        'difficulty_level',
        'image',
    ];

    // Setiap varietas tanaman dimiliki oleh satu kategori
    public function category(): BelongsTo
    {
        return $this->belongsTo(PlantCategory::class, 'category_id');
    }

    // Satu varietas dapat dibudidayakan oleh banyak siswa di tabel user_plants
    public function userPlants(): HasMany
    {
        return $this->hasMany(UserPlant::class, 'plant_id');
    }
}
