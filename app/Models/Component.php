<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Component extends Model
{
    use HasFactory;

    protected $fillable = [
        'type',
        'name',
        'brand',
        'model',
        'price',
        'specs',
        'socket',
        'chipset',
        'form_factor',
        'tdp',
        'image_url',
        // Champs processeur
        'cores',
        'threads',
        'base_clock',
        'boost_clock',
        // Champs GPU
        'vram',
        'vram_type',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'specs' => 'array',
        'tdp' => 'integer',
        'cores' => 'integer',
        'threads' => 'integer',
        'base_clock' => 'decimal:2',
        'boost_clock' => 'decimal:2',
        'vram' => 'integer',
    ];

    /**
     * Types de composants disponibles
     */
    const TYPES = [
        'processor' => [
            'label' => 'Processeur',
            'icon' => 'cpu',
            'color' => '#00D4FF',
        ],
        'motherboard' => [
            'label' => 'Carte Mère',
            'icon' => 'motherboard',
            'color' => '#F59E0B',
        ],
        'gpu' => [
            'label' => 'Carte Graphique',
            'icon' => 'gpu',
            'color' => '#8A2BE2',
        ],
        'ram' => [
            'label' => 'Mémoire RAM',
            'icon' => 'memory',
            'color' => '#10B981',
        ],
        'storage' => [
            'label' => 'Stockage',
            'icon' => 'storage',
            'color' => '#6366F1',
        ],
        'psu' => [
            'label' => 'Alimentation',
            'icon' => 'power',
            'color' => '#EF4444',
        ],
        'case' => [
            'label' => 'Boîtier',
            'icon' => 'case',
            'color' => '#6B7280',
        ],
        'cooling' => [
            'label' => 'Refroidissement',
            'icon' => 'fan',
            'color' => '#0EA5E9',
        ],
    ];

    /**
     * Scope pour filtrer par type
     */
    public function scopeOfType($query, $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Obtenir le label du type
     */
    public function getTypeLabelAttribute()
    {
        return self::TYPES[$this->type]['label'] ?? $this->type;
    }

    /**
     * Obtenir la couleur du type
     */
    public function getTypeColorAttribute()
    {
        return self::TYPES[$this->type]['color'] ?? '#6B7280';
    }

    /**
     * Vérifier la compatibilité avec un autre composant
     */
    public function isCompatibleWith(Component $other): bool
    {
        // Compatibilité CPU <-> Carte Mère (socket)
        if (
            ($this->type === 'processor' && $other->type === 'motherboard') ||
            ($this->type === 'motherboard' && $other->type === 'processor')
        ) {
            return $this->socket === $other->socket;
        }

        // Compatibilité RAM <-> Carte Mère (type DDR)
        if (
            ($this->type === 'ram' && $other->type === 'motherboard') ||
            ($this->type === 'motherboard' && $other->type === 'ram')
        ) {
            $ramType = $this->type === 'ram' ? $this->specs['type'] ?? null : $other->specs['type'] ?? null;
            $mbRamType = $this->type === 'motherboard' ? $this->specs['ram_type'] ?? null : $other->specs['ram_type'] ?? null;
            return $ramType === $mbRamType;
        }

        // Compatibilité Boîtier <-> Carte Mère (form factor)
        if (
            ($this->type === 'case' && $other->type === 'motherboard') ||
            ($this->type === 'motherboard' && $other->type === 'case')
        ) {
            $caseFormFactors = $this->type === 'case' 
                ? ($this->specs['supported_form_factors'] ?? [])
                : ($other->specs['supported_form_factors'] ?? []);
            $mbFormFactor = $this->type === 'motherboard' 
                ? $this->form_factor 
                : $other->form_factor;
            
            return in_array($mbFormFactor, $caseFormFactors);
        }

        return true;
    }
}