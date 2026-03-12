<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Processor extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'brand',
        'model',
        'cores',
        'threads',
        'base_clock',
        'boost_clock',
        'tdp',
        'socket',
        'performance_score',
    ];

    protected $casts = [
        'cores' => 'integer',
        'threads' => 'integer',
        'base_clock' => 'decimal:2',
        'boost_clock' => 'decimal:2',
        'tdp' => 'integer',
        'performance_score' => 'integer',
    ];

    /**
     * Laptops utilisant ce processeur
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
