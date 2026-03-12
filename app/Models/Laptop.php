<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Laptop extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'brand',
        'price',
        'usage_type',
        'processor_id',
        'graphics_card_id',
        'ram_size',
        'ram_type',
        'storage_size',
        'storage_type',
        'screen_size',
        'screen_type',
        'battery_life',
        'weight',
        'performance_score',
        'image_url',
        'description',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'screen_size' => 'decimal:1',
        'weight' => 'decimal:2',
        'performance_score' => 'integer',
        'ram_size' => 'integer',
        'storage_size' => 'integer',
        'battery_life' => 'integer',
    ];

    /**
     * Types d'usage disponibles
     */
    const USAGE_TYPES = [
        'gaming' => 'Gaming',
        'bureautique' => 'Bureautique',
        'creatif' => 'Créatif',
        'all' => 'Polyvalent',
    ];

    /**
     * Relation avec le processeur
     */
    public function processor()
    {
        return $this->belongsTo(Processor::class);
    }

    /**
     * Relation avec la carte graphique
     */
    public function graphicsCard()
    {
        return $this->belongsTo(GraphicsCard::class);
    }

    /**
     * Scope pour filtrer par usage
     */
    public function scopeForUsage($query, $usage)
    {
        if ($usage && $usage !== 'all') {
            return $query->where('usage_type', $usage);
        }
        return $query;
    }

    /**
     * Scope pour filtrer par budget
     */
    public function scopeWithinBudget($query, $min = null, $max = null)
    {
        if ($min) {
            $query->where('price', '>=', $min);
        }
        if ($max) {
            $query->where('price', '<=', $max);
        }
        return $query;
    }

    /**
     * Scope pour filtrer par marque
     */
    public function scopeByBrand($query, $brand)
    {
        if ($brand) {
            return $query->where('brand', $brand);
        }
        return $query;
    }

    /**
     * Scope pour filtrer par stockage
     */
    public function scopeByStorage($query, $storage)
    {
        if (!$storage) return $query;

        switch ($storage) {
            case 'standard':
                return $query->whereBetween('storage_size', [256, 512]);
            case 'confort':
                return $query->where('storage_size', 1000);
            case 'large':
                return $query->where('storage_size', '>=', 2000);
            default:
                return $query;
        }
    }

    /**
     * Obtenir la description vulgarisée du processeur
     */
    public function getProcessorDescriptionAttribute()
    {
        if (!$this->processor) return 'Non spécifié';
        
        $score = $this->performance_score;
        
        if ($score >= 80) return 'Cerveau absolu, le plus puissant';
        if ($score >= 60) return 'Cerveau ultra-rapide pour gamers';
        if ($score >= 40) return 'Cerveau performant pour multitâche';
        if ($score >= 20) return 'Cerveau efficace et économe';
        return 'Cerveau basique pour tâches simples';
    }

    /**
     * Obtenir la description vulgarisée du stockage
     */
    public function getStorageDescriptionAttribute()
    {
        $size = $this->storage_size;
        
        if ($size >= 2000) return 'Espace pour 800 000 photos';
        if ($size >= 1000) return 'Espace pour 400 000 photos';
        if ($size >= 512) return 'Espace pour 100 000 photos';
        return 'Espace pour 50 000 photos';
    }
}
