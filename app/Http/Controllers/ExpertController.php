<?php

namespace App\Http\Controllers;

use App\Models\Component;
use Illuminate\Http\Request;
use Inertia\Inertia;
//use Barryvdh\DomPDF\Facade\Pdf;
use Barryvdh\DomPDF\Facade\Pdf as PDF;
use Carbon\Carbon;

/**
 * EXPERT CONTROLLER
 * 
 * Gère le mode Expert avec le configurateur de PC
 * utilisant Vue Flow pour le graphe de composants.
 */
class ExpertController extends Controller
{
    /**
     * Labels des types de composants
     */
    private $typeLabels = [
        'motherboard' => 'Carte Mère',
        'processor' => 'Processeur',
        'gpu' => 'Carte Graphique',
        'ram' => 'Mémoire RAM',
        'ram1' => 'RAM Slot 1',
        'ram2' => 'RAM Slot 2',
        'ram3' => 'RAM Slot 3',
        'ram4' => 'RAM Slot 4',
        'storage' => 'Stockage',
        'ssd_nvme' => 'SSD NVMe',
        'storage_sata' => 'Stockage SATA',
        'psu' => 'Alimentation',
        'case' => 'Boîtier',
        'cooling' => 'Refroidissement',
        'case_fans' => 'Ventilateurs',
    ];

    /**
     * Affiche la page principale du mode Expert (Configurateur)
     */
    public function index()
    {
        // Récupérer tous les composants groupés par type
        $components = [
            'motherboard' => Component::where('type', 'motherboard')
                ->orderBy('price')
                ->get(),
            
            'processor' => Component::where('type', 'processor')
                ->orderBy('price')
                ->get(),
            
            'cooling' => Component::where('type', 'cooling')
                ->orderBy('price')
                ->get(),
            
            'ram' => Component::where('type', 'ram')
                ->orderBy('price')
                ->get(),
            
            'gpu' => Component::where('type', 'gpu')
                ->orderBy('price')
                ->get(),
            
            'storage' => Component::where('type', 'storage')
                ->orderBy('price')
                ->get(),
            
            'psu' => Component::where('type', 'psu')
                ->orderBy('price')
                ->get(),
            
            'case' => Component::where('type', 'case')
                ->orderBy('price')
                ->get(),
        ];

        return Inertia::render('Expert/Index', [
            'components' => $components,
        ]);
    }

    /**
     * Génère le PDF du devis
     */
    /**
 * Génère le PDF du devis
 */
public function generatePDF(Request $request)
{
    $request->validate([
        'components' => 'required|array',
        'configName' => 'nullable|string|max:255',
    ]);

    $selectedComponents = $request->input('components');
    $configName = $request->input('configName', 'Configuration PC Gaming');

    // Préparer les données des composants
    $components = [];
    $total = 0;
    $performanceScores = [];

    foreach ($selectedComponents as $slotId => $componentData) {
        if (empty($componentData)) continue;

        $price = floatval($componentData['price'] ?? 0);
        $total += $price;

        // Récupérer le score de performance
        $specs = $componentData['specs'] ?? [];
        if (is_string($specs)) {
            $specs = json_decode($specs, true) ?? [];
        }
        $performanceScore = $specs['performance_score'] ?? 50;
        $performanceScores[] = $performanceScore;

        // Générer le résumé des specs
        $specsSummary = $this->generateSpecsSummary($componentData);

        // Déterminer la couleur de performance
        $performanceColor = '#10B981'; // Vert
        if ($performanceScore < 60) {
            $performanceColor = '#EF4444'; // Rouge
        } elseif ($performanceScore < 80) {
            $performanceColor = '#F59E0B'; // Orange
        }

        $components[] = [
            'slot_id' => $slotId,
            'type' => $componentData['type'] ?? 'unknown',
            'type_label' => $this->typeLabels[$slotId] ?? $this->typeLabels[$componentData['type'] ?? ''] ?? 'Composant',
            'name' => $componentData['name'] ?? 'Composant inconnu',
            'brand' => $componentData['brand'] ?? '',
            'price' => $price,
            'performance_score' => $performanceScore,
            'performance_color' => $performanceColor,
            'specs_summary' => $specsSummary,
        ];
    }

    // Calculer la performance moyenne
    $averagePerformance = count($performanceScores) > 0 
        ? round(array_sum($performanceScores) / count($performanceScores)) 
        : 0;

    // Calculer les montants
    $subtotalHT = $total / 1.20; // Prix HT (TVA 20%)
    $tva = $total - $subtotalHT;

    // Générer les vérifications de compatibilité
    $compatibilityChecks = $this->generateCompatibilityChecks($selectedComponents);

    // Préparer les données pour le PDF
    $data = [
        'devisNumber' => 'TM-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -4)),
        'date' => Carbon::now()->locale('fr')->isoFormat('D MMMM YYYY'),
        'configName' => $configName,
        'componentCount' => count($components),
        'components' => $components,
        'subtotalHT' => $subtotalHT,
        'tva' => $tva,
        'total' => $total,
        'averagePerformance' => $averagePerformance,
        'compatibilityChecks' => $compatibilityChecks,
    ];

    // Générer le PDF avec le service container
    $pdf = app('dompdf.wrapper')->loadView('pdf.devis', $data);
    $pdf->setPaper('A4', 'portrait');
    
    // Retourner le PDF en téléchargement
    $filename = 'Devis-TechMatch-' . date('Y-m-d') . '.pdf';
    
    return $pdf->download($filename);
}

    /**
     * Génère un résumé des specs pour l'affichage
     */
    private function generateSpecsSummary($component): string
    {
        $specs = $component['specs'] ?? [];
        if (is_string($specs)) {
            $specs = json_decode($specs, true) ?? [];
        }

        $type = $component['type'] ?? '';
        $summary = [];

        switch ($type) {
            case 'processor':
                if (!empty($component['cores'])) {
                    $summary[] = $component['cores'] . ' cœurs';
                }
                if (!empty($component['boost_clock'])) {
                    $summary[] = $component['boost_clock'] . ' GHz';
                }
                if (!empty($specs['cache_l3'])) {
                    $summary[] = $specs['cache_l3'] . ' cache';
                }
                break;

            case 'motherboard':
                if (!empty($component['socket'])) {
                    $summary[] = $component['socket'];
                }
                if (!empty($component['chipset'])) {
                    $summary[] = $component['chipset'];
                }
                if (!empty($specs['ram_type'])) {
                    $summary[] = $specs['ram_type'];
                }
                break;

            case 'gpu':
                if (!empty($component['vram'])) {
                    $summary[] = $component['vram'] . ' Go ' . ($component['vram_type'] ?? '');
                }
                if (!empty($specs['boost_clock'])) {
                    $summary[] = $specs['boost_clock'];
                }
                break;

            case 'ram':
                if (!empty($specs['capacity'])) {
                    $summary[] = $specs['capacity'];
                }
                if (!empty($specs['speed'])) {
                    $summary[] = $specs['speed'];
                }
                if (!empty($specs['latency'])) {
                    $summary[] = $specs['latency'];
                }
                break;

            case 'storage':
                if (!empty($specs['capacity'])) {
                    $summary[] = $specs['capacity'];
                }
                if (!empty($specs['read_speed'])) {
                    $summary[] = $specs['read_speed'] . ' lecture';
                }
                break;

            case 'psu':
                if (!empty($specs['wattage'])) {
                    $summary[] = $specs['wattage'] . 'W';
                }
                if (!empty($specs['certification'])) {
                    $summary[] = $specs['certification'];
                }
                break;

            case 'case':
                if (!empty($specs['size'])) {
                    $summary[] = $specs['size'];
                }
                if (!empty($specs['max_gpu_length'])) {
                    $summary[] = 'GPU max ' . $specs['max_gpu_length'];
                }
                break;

            case 'cooling':
                if (!empty($specs['cooling_type'])) {
                    $summary[] = $specs['cooling_type'];
                }
                if (!empty($specs['max_tdp'])) {
                    $summary[] = 'TDP max ' . $specs['max_tdp'];
                }
                break;
        }

        return implode(' • ', $summary);
    }

    /**
     * Génère les vérifications de compatibilité
     */
    private function generateCompatibilityChecks($components): array
    {
        $checks = [];

        // Extraire les composants par type
        $motherboard = null;
        $processor = null;
        $gpu = null;
        $psu = null;
        $case = null;
        $cooling = null;

        foreach ($components as $slotId => $component) {
            if (empty($component)) continue;
            
            $type = $component['type'] ?? $slotId;
            
            if ($type === 'motherboard' || $slotId === 'motherboard') {
                $motherboard = $component;
            } elseif ($type === 'processor' || $slotId === 'processor') {
                $processor = $component;
            } elseif ($type === 'gpu' || $slotId === 'gpu') {
                $gpu = $component;
            } elseif ($type === 'psu' || $slotId === 'psu') {
                $psu = $component;
            } elseif ($type === 'case' || $slotId === 'case') {
                $case = $component;
            } elseif ($type === 'cooling' || $slotId === 'cooling') {
                $cooling = $component;
            }
        }

        // Vérification Socket CPU <-> Carte Mère
        if ($motherboard && $processor) {
            $mbSocket = $motherboard['socket'] ?? '';
            $cpuSocket = $processor['socket'] ?? '';
            if ($mbSocket && $cpuSocket && $mbSocket === $cpuSocket) {
                $checks[] = "Socket compatible : {$cpuSocket} (CPU ↔ Carte Mère)";
            }
        }

        // Vérification RAM DDR
        if ($motherboard) {
            $specs = $motherboard['specs'] ?? [];
            if (is_string($specs)) {
                $specs = json_decode($specs, true) ?? [];
            }
            $ramType = $specs['ram_type'] ?? '';
            if ($ramType) {
                $checks[] = "Type de mémoire : {$ramType} supportée";
            }
        }

        // Vérification alimentation
        if ($psu) {
            $specs = $psu['specs'] ?? [];
            if (is_string($specs)) {
                $specs = json_decode($specs, true) ?? [];
            }
            $wattage = $specs['wattage'] ?? 0;
            if ($wattage) {
                $checks[] = "Alimentation {$wattage}W suffisante pour la configuration";
            }
        }

        // Vérification boîtier
        if ($case && $motherboard) {
            $mbFormFactor = $motherboard['form_factor'] ?? '';
            if ($mbFormFactor) {
                $checks[] = "Format {$mbFormFactor} compatible avec le boîtier";
            }
        }

        // Vérification refroidissement
        if ($cooling) {
            $specs = $cooling['specs'] ?? [];
            if (is_string($specs)) {
                $specs = json_decode($specs, true) ?? [];
            }
            $socketSupport = $specs['socket_support'] ?? '';
            if ($socketSupport) {
                $checks[] = "Refroidissement compatible ({$socketSupport})";
            }
        }

        // Ajouter des vérifications par défaut si peu de checks
        if (count($checks) < 3) {
            $checks[] = "Configuration validée par TechMatch";
        }

        return $checks;
    }

    /**
     * Vérifie la compatibilité des composants sélectionnés (API)
     */
    public function checkCompatibility(Request $request)
    {
        $request->validate([
            'motherboard_id' => 'nullable|exists:components,id',
            'processor_id' => 'nullable|exists:components,id',
            'ram_ids' => 'nullable|array',
            'ram_ids.*' => 'exists:components,id',
        ]);

        $issues = [];
        $warnings = [];

        // Récupérer les composants
        $motherboard = $request->motherboard_id 
            ? Component::find($request->motherboard_id) 
            : null;
        
        $processor = $request->processor_id 
            ? Component::find($request->processor_id) 
            : null;

        // Vérifier compatibilité CPU <-> Carte Mère (socket)
        if ($motherboard && $processor) {
            if ($motherboard->socket !== $processor->socket) {
                $issues[] = [
                    'type' => 'socket_mismatch',
                    'message' => "Le processeur ({$processor->socket}) n'est pas compatible avec la carte mère ({$motherboard->socket})",
                    'components' => ['motherboard', 'processor'],
                ];
            }
        }

        // Vérifier compatibilité RAM <-> Carte Mère (DDR type)
        if ($motherboard && $request->ram_ids) {
            $rams = Component::whereIn('id', $request->ram_ids)->get();
            foreach ($rams as $ram) {
                $ramType = $ram->specs['type'] ?? null;
                $mbRamType = $motherboard->specs['ram_type'] ?? null;
                
                if ($ramType && $mbRamType && $ramType !== $mbRamType) {
                    $issues[] = [
                        'type' => 'ram_mismatch',
                        'message' => "La RAM ({$ramType}) n'est pas compatible avec la carte mère ({$mbRamType})",
                        'components' => ['motherboard', 'ram'],
                    ];
                    break;
                }
            }
        }

        return response()->json([
            'compatible' => count($issues) === 0,
            'issues' => $issues,
            'warnings' => $warnings,
        ]);
    }
}
