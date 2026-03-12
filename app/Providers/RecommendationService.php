<?php

namespace App\Services;

use App\Models\Laptop;
use Illuminate\Support\Collection;

class RecommendationService
{
    /**
     * Pondération des critères selon l'usage
     */
    private const WEIGHTS = [
        'gaming' => [
            'performance' => 0.40,
            'gpu' => 0.30,
            'ram' => 0.15,
            'storage' => 0.10,
            'battery' => 0.05,
        ],
        'bureautique' => [
            'performance' => 0.15,
            'gpu' => 0.05,
            'ram' => 0.15,
            'storage' => 0.20,
            'battery' => 0.45,
        ],
        'creatif' => [
            'performance' => 0.30,
            'gpu' => 0.25,
            'ram' => 0.25,
            'storage' => 0.15,
            'battery' => 0.05,
        ],
        'all' => [
            'performance' => 0.25,
            'gpu' => 0.20,
            'ram' => 0.20,
            'storage' => 0.20,
            'battery' => 0.15,
        ],
    ];

    /**
     * Obtenir les recommandations basées sur les filtres
     */
    public function getRecommendations(array $filters): array
    {
        $usage = $filters['usage'] ?? 'all';
        
        // Query de base
        $query = Laptop::with(['processor', 'graphicsCard'])
            ->forUsage($usage)
            ->withinBudget($filters['budget_min'] ?? null, $filters['budget_max'] ?? null)
            ->byBrand($filters['brand'] ?? null)
            ->byStorage($filters['storage'] ?? null);

        // Récupérer tous les laptops correspondants
        $laptops = $query->get();

        // Calculer le score pour chaque laptop
        $scored = $laptops->map(function ($laptop) use ($usage) {
            $laptop->match_score = $this->calculateScore($laptop, $usage);
            return $laptop;
        });

        // Trier par score décroissant
        $sorted = $scored->sortByDesc('match_score')->values();

        // Séparer le Top 3 et les autres
        $top3 = $sorted->take(3);
        $others = $sorted->skip(3);

        return [
            'top3' => $top3,
            'others' => $others,
            'all' => $sorted,
            'total' => $sorted->count(),
        ];
    }

    /**
     * Calculer le score de correspondance d'un laptop
     */
    public function calculateScore(Laptop $laptop, string $usage): int
    {
        $weights = self::WEIGHTS[$usage] ?? self::WEIGHTS['all'];
        
        // Normaliser les valeurs sur 100
        $scores = [
            'performance' => $laptop->performance_score ?? 50,
            'gpu' => $laptop->graphicsCard?->performance_score ?? 30,
            'ram' => $this->normalizeRam($laptop->ram_size),
            'storage' => $this->normalizeStorage($laptop->storage_size),
            'battery' => $this->normalizeBattery($laptop->battery_life),
        ];

        // Calculer le score pondéré
        $totalScore = 0;
        foreach ($weights as $criterion => $weight) {
            $totalScore += ($scores[$criterion] ?? 50) * $weight;
        }

        return (int) round($totalScore);
    }

    /**
     * Comparer deux laptops pour le Duel Technique
     */
    public function compareLaptops(Laptop $laptop1, Laptop $laptop2): array
    {
        $criteria = [
            'price' => [
                'label' => 'Prix',
                'value1' => $laptop1->price,
                'value2' => $laptop2->price,
                'winner' => $laptop1->price < $laptop2->price ? 1 : ($laptop1->price > $laptop2->price ? 2 : 0),
                'lower_is_better' => true,
            ],
            'weight' => [
                'label' => 'Poids',
                'value1' => $laptop1->weight,
                'value2' => $laptop2->weight,
                'winner' => $laptop1->weight < $laptop2->weight ? 1 : ($laptop1->weight > $laptop2->weight ? 2 : 0),
                'lower_is_better' => true,
                'badge1' => $laptop1->weight <= 1.2 ? 'Plume' : null,
                'badge2' => $laptop2->weight <= 1.2 ? 'Plume' : null,
            ],
            'battery_life' => [
                'label' => 'Autonomie',
                'value1' => $laptop1->battery_life,
                'value2' => $laptop2->battery_life,
                'winner' => $laptop1->battery_life > $laptop2->battery_life ? 1 : ($laptop1->battery_life < $laptop2->battery_life ? 2 : 0),
                'lower_is_better' => false,
                'unit' => 'h',
            ],
            'screen_size' => [
                'label' => 'Écran',
                'value1' => $laptop1->screen_size,
                'value2' => $laptop2->screen_size,
                'winner' => 0, // Pas de gagnant, c'est une préférence
                'unit' => 'pouces',
                'description1' => $laptop1->screen_size <= 14 ? 'Compact (Facile à transporter)' : 'Confortable',
                'description2' => $laptop2->screen_size <= 14 ? 'Compact (Facile à transporter)' : 'Confortable',
            ],
            'performance' => [
                'label' => 'Puissance Processeur',
                'value1' => $laptop1->processor?->name ?? 'N/A',
                'value2' => $laptop2->processor?->name ?? 'N/A',
                'score1' => $laptop1->performance_score,
                'score2' => $laptop2->performance_score,
                'winner' => $laptop1->performance_score > $laptop2->performance_score ? 1 : ($laptop1->performance_score < $laptop2->performance_score ? 2 : 0),
                'lower_is_better' => false,
            ],
            'graphics' => [
                'label' => 'Carte Graphique',
                'value1' => $laptop1->graphicsCard?->name ?? 'Intégrée',
                'value2' => $laptop2->graphicsCard?->name ?? 'Intégrée',
                'winner' => 0,
            ],
            'ram' => [
                'label' => 'RAM',
                'value1' => "{$laptop1->ram_size} Go {$laptop1->ram_type}",
                'value2' => "{$laptop2->ram_size} Go {$laptop2->ram_type}",
                'winner' => $laptop1->ram_size > $laptop2->ram_size ? 1 : ($laptop1->ram_size < $laptop2->ram_size ? 2 : 0),
                'lower_is_better' => false,
            ],
            'storage' => [
                'label' => 'Stockage',
                'value1' => "{$laptop1->storage_size} Go",
                'value2' => "{$laptop2->storage_size} Go",
                'winner' => $laptop1->storage_size > $laptop2->storage_size ? 1 : ($laptop1->storage_size < $laptop2->storage_size ? 2 : 0),
                'lower_is_better' => false,
            ],
        ];

        // Déterminer le "verdict" global
        $laptop1Wins = collect($criteria)->where('winner', 1)->count();
        $laptop2Wins = collect($criteria)->where('winner', 2)->count();

        return [
            'criteria' => $criteria,
            'verdict' => [
                'laptop1_wins' => $laptop1Wins,
                'laptop2_wins' => $laptop2Wins,
                'recommended' => $laptop1Wins > $laptop2Wins ? 1 : ($laptop2Wins > $laptop1Wins ? 2 : 0),
            ],
            'tags' => [
                'laptop1' => $this->generateTags($laptop1),
                'laptop2' => $this->generateTags($laptop2),
            ],
        ];
    }

    /**
     * Générer les tags pour un laptop
     */
    private function generateTags(Laptop $laptop): array
    {
        $tags = [];

        if ($laptop->battery_life >= 15) {
            $tags[] = ['text' => 'Meilleure autonomie de sa catégorie', 'type' => 'success'];
        }
        if ($laptop->weight <= 1.3) {
            $tags[] = ['text' => 'Idéal pour bouger', 'type' => 'info'];
        }
        if ($laptop->performance_score >= 80) {
            $tags[] = ['text' => 'Puissance maximale', 'type' => 'expert'];
        }
        if ($laptop->price <= 800) {
            $tags[] = ['text' => 'Le choix malin', 'type' => 'success'];
        }

        return $tags;
    }

    /**
     * Normaliser la RAM sur 100
     */
    private function normalizeRam(int $ram): int
    {
        // 8 Go = 30, 16 Go = 50, 32 Go = 75, 64 Go = 100
        if ($ram >= 64) return 100;
        if ($ram >= 32) return 75;
        if ($ram >= 16) return 50;
        if ($ram >= 8) return 30;
        return 15;
    }

    /**
     * Normaliser le stockage sur 100
     */
    private function normalizeStorage(int $storage): int
    {
        // 256 Go = 25, 512 Go = 50, 1 To = 75, 2 To+ = 100
        if ($storage >= 2000) return 100;
        if ($storage >= 1000) return 75;
        if ($storage >= 512) return 50;
        if ($storage >= 256) return 25;
        return 10;
    }

    /**
     * Normaliser l'autonomie sur 100
     */
    private function normalizeBattery(int $hours): int
    {
        // 4h = 20, 8h = 50, 12h = 75, 18h+ = 100
        if ($hours >= 18) return 100;
        if ($hours >= 12) return 75;
        if ($hours >= 8) return 50;
        if ($hours >= 4) return 25;
        return 10;
    }
}
