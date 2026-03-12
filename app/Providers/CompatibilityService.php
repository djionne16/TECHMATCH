<?php

namespace App\Services;

use App\Models\Component;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class CompatibilityService
{
    /**
     * Règles de compatibilité entre types de composants
     */
    private const COMPATIBILITY_RULES = [
        'processor-motherboard' => 'socket',
        'ram-motherboard' => 'ram_type',
        'case-motherboard' => 'form_factor',
        'cooling-processor' => 'socket',
    ];

    /**
     * Vérifier la compatibilité de tous les composants
     */
    public function checkAll(Collection $components): array
    {
        $issues = [];
        $warnings = [];
        $compatible = true;

        // Indexer les composants par type
        $byType = $components->groupBy('type');

        // Vérifier CPU <-> Carte Mère
        if ($byType->has('processor') && $byType->has('motherboard')) {
            $cpu = $byType['processor']->first();
            $mb = $byType['motherboard']->first();
            
            if ($cpu->socket !== $mb->socket) {
                $issues[] = [
                    'type' => 'error',
                    'message' => "Socket incompatible : le processeur ({$cpu->socket}) ne correspond pas à la carte mère ({$mb->socket})",
                    'components' => ['processor', 'motherboard'],
                ];
                $compatible = false;
            }
        }

        // Vérifier RAM <-> Carte Mère
        if ($byType->has('ram') && $byType->has('motherboard')) {
            $ram = $byType['ram']->first();
            $mb = $byType['motherboard']->first();
            
            $ramType = $ram->specs['type'] ?? null;
            $mbRamType = $mb->specs['ram_type'] ?? null;
            
            if ($ramType && $mbRamType && $ramType !== $mbRamType) {
                $issues[] = [
                    'type' => 'error',
                    'message' => "Type de RAM incompatible : {$ramType} vs {$mbRamType} supporté",
                    'components' => ['ram', 'motherboard'],
                ];
                $compatible = false;
            }
        }

        // Vérifier Boîtier <-> Carte Mère
        if ($byType->has('case') && $byType->has('motherboard')) {
            $case = $byType['case']->first();
            $mb = $byType['motherboard']->first();
            
            $supportedFormFactors = $case->specs['supported_form_factors'] ?? [];
            
            if (!empty($supportedFormFactors) && !in_array($mb->form_factor, $supportedFormFactors)) {
                $issues[] = [
                    'type' => 'error',
                    'message' => "Format carte mère incompatible : {$mb->form_factor} non supporté par le boîtier",
                    'components' => ['case', 'motherboard'],
                ];
                $compatible = false;
            }
        }

        // Vérifier TDP total vs Alimentation
        if ($byType->has('psu')) {
            $psu = $byType['psu']->first();
            $psuWattage = $psu->specs['wattage'] ?? 0;
            
            $totalTdp = $components->sum('tdp');
            $recommendedPsu = $totalTdp * 1.3; // 30% de marge
            
            if ($psuWattage < $recommendedPsu) {
                $warnings[] = [
                    'type' => 'warning',
                    'message' => "Alimentation potentiellement insuffisante : {$psuWattage}W pour {$totalTdp}W de TDP (recommandé : {$recommendedPsu}W)",
                    'components' => ['psu'],
                ];
            }
        }

        // Vérifier les composants requis manquants
        $required = ['motherboard', 'processor', 'ram', 'storage', 'psu', 'case'];
        $missing = [];
        
        foreach ($required as $type) {
            if (!$byType->has($type)) {
                $missing[] = Component::TYPES[$type]['label'] ?? $type;
            }
        }

        return [
            'compatible' => $compatible,
            'issues' => $issues,
            'warnings' => $warnings,
            'missing' => $missing,
            'complete' => empty($missing),
            'total_tdp' => $components->sum('tdp'),
            'total_price' => $components->sum('price'),
        ];
    }

    /**
     * Filtrer les composants compatibles avec la sélection actuelle
     */
    public function filterCompatible(Builder $query, array $selectedComponents): Builder
    {
        if (empty($selectedComponents)) {
            return $query;
        }

        $selected = Component::whereIn('id', $selectedComponents)->get();
        
        // Trouver la carte mère si présente
        $motherboard = $selected->firstWhere('type', 'motherboard');
        
        // Trouver le processeur si présent
        $processor = $selected->firstWhere('type', 'processor');

        return $query->where(function ($q) use ($motherboard, $processor) {
            $q->where(function ($subQ) use ($motherboard, $processor) {
                // Filtrer les processeurs par socket de la carte mère
                if ($motherboard) {
                    $subQ->orWhere(function ($cpuQ) use ($motherboard) {
                        $cpuQ->where('type', 'processor')
                             ->where('socket', $motherboard->socket);
                    });
                }
                
                // Filtrer les cartes mères par socket du processeur
                if ($processor) {
                    $subQ->orWhere(function ($mbQ) use ($processor) {
                        $mbQ->where('type', 'motherboard')
                            ->where('socket', $processor->socket);
                    });
                }
                
                // Les autres types ne sont pas filtrés strictement
                $subQ->orWhereNotIn('type', ['processor', 'motherboard']);
            });
        });
    }

    /**
     * Obtenir les composants compatibles pour un type donné
     */
    public function getCompatibleComponents(string $type, Collection $selectedComponents): Collection
    {
        $query = Component::where('type', $type);
        
        // Appliquer les filtres de compatibilité
        $motherboard = $selectedComponents->firstWhere('type', 'motherboard');
        $processor = $selectedComponents->firstWhere('type', 'processor');

        switch ($type) {
            case 'processor':
                if ($motherboard) {
                    $query->where('socket', $motherboard->socket);
                }
                break;
                
            case 'motherboard':
                if ($processor) {
                    $query->where('socket', $processor->socket);
                }
                break;
                
            case 'ram':
                if ($motherboard) {
                    $ramType = $motherboard->specs['ram_type'] ?? null;
                    if ($ramType) {
                        $query->whereJsonContains('specs->type', $ramType);
                    }
                }
                break;
                
            case 'cooling':
                if ($processor) {
                    // Vérifier que le ventirad supporte le socket
                    $query->where(function ($q) use ($processor) {
                        $q->where('socket', $processor->socket)
                          ->orWhereJsonContains('specs->supported_sockets', $processor->socket);
                    });
                }
                break;
        }

        return $query->orderBy('price')->get();
    }
}
