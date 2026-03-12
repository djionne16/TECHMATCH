<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GraphicsCard extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'brand',
        'model',
        'vram',
        'vram_type',
        'tdp',
        'performance_score',
    ];

    protected $casts = [
        'vram' => 'integer',
        'tdp' => 'integer',
        'performance_score' => 'integer',
    ];

    /**
     * Laptops utilisant cette carte graphique
     */
    public function laptops()
    {
        return $this->hasMany(Laptop::class);
    }

    /**
     * Obtenir le nom complet
     */
    public function getFullNameAttribute()
    {
        return "{$this->brand} {$this->name}";
    }
}
