<?php

namespace App\Http\Controllers;

use App\Models\Component;
use App\Services\CompatibilityService;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ComponentController extends Controller
{
    protected $compatibilityService;

    public function __construct(CompatibilityService $compatibilityService)
    {
        $this->compatibilityService = $compatibilityService;
    }

    /**
     * Affiche le configurateur Expert (graphe de nœuds)
     */
    public function index()
    {
        // Structure des nœuds pour Vue Flow
        $nodes = $this->getConfiguratorNodes();
        $edges = $this->getConfiguratorEdges();

        return Inertia::render('Expert/Configurator', [
            'initialNodes' => $nodes,
            'initialEdges' => $edges,
            'componentTypes' => Component::TYPES,
        ]);
    }

    /**
     * Récupère les composants par type
     */
    public function byType(Request $request, string $type)
    {
        $query = Component::where('type', $type);

        // Filtrer par compatibilité si des composants sont déjà sélectionnés
        if ($request->has('selected_components')) {
            $selectedComponents = $request->get('selected_components');
            $query = $this->compatibilityService->filterCompatible($query, $selectedComponents);
        }

        // Recherche
        if ($request->has('search')) {
            $search = $request->get('search');
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('brand', 'like', "%{$search}%");
            });
        }

        $components = $query->orderBy('price')->get();

        return response()->json([
            'components' => $components,
            'type' => $type,
        ]);
    }

    /**
     * Vérifie la compatibilité entre composants
     */
    public function checkCompatibility(Request $request)
    {
        $request->validate([
            'components' => 'required|array',
            'components.*' => 'exists:components,id',
        ]);

        $components = Component::whereIn('id', $request->components)->get();
        
        $result = $this->compatibilityService->checkAll($components);

        return response()->json($result);
    }

    /**
     * Calcule le prix total de la configuration
     */
    public function calculateTotal(Request $request)
    {
        $request->validate([
            'component_ids' => 'required|array',
            'component_ids.*' => 'exists:components,id',
        ]);

        $total = Component::whereIn('id', $request->component_ids)->sum('price');

        return response()->json([
            'total' => $total,
            'formatted' => number_format($total, 2, ',', ' ') . ' €',
        ]);
    }

    /**
     * Affiche le récapitulatif de la configuration
     */
    public function summary(Request $request)
    {
        $componentIds = $request->get('components', []);
        
        $components = Component::whereIn('id', $componentIds)->get();
        $total = $components->sum('price');
        
        $compatibility = $this->compatibilityService->checkAll($components);

        return Inertia::render('Expert/Summary', [
            'components' => $components,
            'total' => $total,
            'compatibility' => $compatibility,
        ]);
    }

    /**
     * Définit les nœuds du configurateur
     */
    private function getConfiguratorNodes(): array
    {
        return [
            // Carte Mère (centre)
            [
                'id' => 'motherboard',
                'type' => 'component',
                'position' => ['x' => 400, 'y' => 300],
                'data' => [
                    'label' => 'Carte Mère',
                    'type' => 'motherboard',
                    'icon' => 'motherboard',
                    'required' => true,
                ],
            ],
            // Processeur
            [
                'id' => 'processor',
                'type' => 'component',
                'position' => ['x' => 400, 'y' => 100],
                'data' => [
                    'label' => 'Processeur',
                    'type' => 'processor',
                    'icon' => 'cpu',
                    'required' => true,
                ],
            ],
            // Refroidissement CPU
            [
                'id' => 'cooling',
                'type' => 'component',
                'position' => ['x' => 200, 'y' => 100],
                'data' => [
                    'label' => 'Refroidissement CPU',
                    'type' => 'cooling',
                    'icon' => 'fan',
                    'required' => true,
                ],
            ],
            // RAM Slot 1
            [
                'id' => 'ram1',
                'type' => 'component',
                'position' => ['x' => 600, 'y' => 150],
                'data' => [
                    'label' => 'RAM Slot 1',
                    'type' => 'ram',
                    'icon' => 'memory',
                    'required' => true,
                ],
            ],
            // RAM Slot 2
            [
                'id' => 'ram2',
                'type' => 'component',
                'position' => ['x' => 700, 'y' => 250],
                'data' => [
                    'label' => 'RAM Slot 2',
                    'type' => 'ram',
                    'icon' => 'memory',
                    'required' => false,
                ],
            ],
            // Carte Graphique
            [
                'id' => 'gpu',
                'type' => 'component',
                'position' => ['x' => 400, 'y' => 500],
                'data' => [
                    'label' => 'Carte Graphique',
                    'type' => 'gpu',
                    'icon' => 'gpu',
                    'required' => false,
                ],
            ],
            // SSD NVMe
            [
                'id' => 'ssd',
                'type' => 'component',
                'position' => ['x' => 150, 'y' => 300],
                'data' => [
                    'label' => 'SSD NVMe',
                    'type' => 'storage',
                    'icon' => 'storage',
                    'required' => true,
                ],
            ],
            // Alimentation
            [
                'id' => 'psu',
                'type' => 'component',
                'position' => ['x' => 650, 'y' => 450],
                'data' => [
                    'label' => 'Alimentation',
                    'type' => 'psu',
                    'icon' => 'power',
                    'required' => true,
                ],
            ],
            // Boîtier
            [
                'id' => 'case',
                'type' => 'component',
                'position' => ['x' => 400, 'y' => 650],
                'data' => [
                    'label' => 'Boîtier',
                    'type' => 'case',
                    'icon' => 'case',
                    'required' => true,
                ],
            ],
        ];
    }

    /**
     * Définit les connexions entre nœuds
     */
    private function getConfiguratorEdges(): array
    {
        return [
            // CPU -> Carte Mère (socket)
            [
                'id' => 'e-cpu-mb',
                'source' => 'processor',
                'target' => 'motherboard',
                'type' => 'smoothstep',
                'animated' => true,
                'style' => ['stroke' => '#00D4FF'],
            ],
            // Cooling -> CPU
            [
                'id' => 'e-cool-cpu',
                'source' => 'cooling',
                'target' => 'processor',
                'type' => 'smoothstep',
                'animated' => true,
                'style' => ['stroke' => '#10B981'],
            ],
            // RAM -> Carte Mère
            [
                'id' => 'e-ram1-mb',
                'source' => 'ram1',
                'target' => 'motherboard',
                'type' => 'smoothstep',
                'animated' => true,
                'style' => ['stroke' => '#F59E0B'],
            ],
            [
                'id' => 'e-ram2-mb',
                'source' => 'ram2',
                'target' => 'motherboard',
                'type' => 'smoothstep',
                'animated' => true,
                'style' => ['stroke' => '#F59E0B'],
            ],
            // GPU -> Carte Mère (PCIe)
            [
                'id' => 'e-gpu-mb',
                'source' => 'gpu',
                'target' => 'motherboard',
                'type' => 'smoothstep',
                'animated' => true,
                'style' => ['stroke' => '#8A2BE2'],
            ],
            // SSD -> Carte Mère (M.2)
            [
                'id' => 'e-ssd-mb',
                'source' => 'ssd',
                'target' => 'motherboard',
                'type' => 'smoothstep',
                'animated' => true,
                'style' => ['stroke' => '#00D4FF'],
            ],
            // PSU -> Carte Mère
            [
                'id' => 'e-psu-mb',
                'source' => 'psu',
                'target' => 'motherboard',
                'type' => 'smoothstep',
                'animated' => true,
                'style' => ['stroke' => '#EF4444'],
            ],
            // Case -> Carte Mère
            [
                'id' => 'e-case-mb',
                'source' => 'case',
                'target' => 'motherboard',
                'type' => 'smoothstep',
                'animated' => true,
                'style' => ['stroke' => '#6B7280'],
            ],
        ];
    }
}
