<?php

namespace App\Http\Controllers;

use App\Models\Laptop;
use App\Services\RecommendationService;
use Illuminate\Http\Request;
use Inertia\Inertia;

class LaptopController extends Controller
{
    protected $recommendationService;

    public function __construct(RecommendationService $recommendationService)
    {
        $this->recommendationService = $recommendationService;
    }

    /**
     * Affiche la liste des laptops avec filtres (Mode Novice)
     */
    public function index(Request $request)
    {
        // Récupérer les filtres depuis la requête
        $filters = [
            'usage' => $request->get('usage', 'all'),
            'budget_min' => $request->get('budget_min'),
            'budget_max' => $request->get('budget_max'),
            'brand' => $request->get('brand'),
            'storage' => $request->get('storage'),
        ];

        // Obtenir les recommandations
        $recommendations = $this->recommendationService->getRecommendations($filters);

        // Récupérer les options pour les filtres
        $brands = Laptop::distinct()->pluck('brand')->sort()->values();
        
        return Inertia::render('Novice/Index', [
            'laptops' => $recommendations['top3']->merge($recommendations['others']),
            'topRecommendations' => $recommendations['top3'],
            'filters' => $filters,
            'brands' => $brands,
            'totalCount' => $recommendations['total'],
        ]);
    }

    /**
     * Affiche les détails d'un laptop
     */
    public function show(Laptop $laptop)
    {
        $laptop->load(['processor', 'graphicsCard']);
        
        return Inertia::render('Novice/Show', [
            'laptop' => $laptop,
        ]);
    }

    /**
     * Compare deux laptops (Duel Technique)
     */
    public function compare(Request $request)
    {
        $request->validate([
            'laptop_ids' => 'required|array|size:2',
            'laptop_ids.*' => 'exists:laptops,id',
        ]);

        $laptops = Laptop::with(['processor', 'graphicsCard'])
            ->whereIn('id', $request->laptop_ids)
            ->get();

        // Déterminer le gagnant pour chaque critère
        $comparison = $this->recommendationService->compareLaptops(
            $laptops[0], 
            $laptops[1]
        );

        return Inertia::render('Novice/Comparison', [
            'laptops' => $laptops,
            'comparison' => $comparison,
        ]);
    }
}
