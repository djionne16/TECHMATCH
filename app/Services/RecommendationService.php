<?php

namespace App\Services;

use App\Models\Laptop;
use Illuminate\Support\Collection;

class RecommendationService
{
    /**
     * Poids des critères selon l'usage
     */
    private const WEIGHTS = [
        'gaming' => [
            'performance' => 0.40,
            'graphics' => 0.30,
            'ram' => 0.15,
            'storage' => 0.10,
            'battery' => 0.05,
        ],
        'bureautique' => [
            'battery' => 0.35,
            'weight' => 0.25,
            'performance' => 0.20,
            'storage' => 0.15,
            'ram' => 0.05,
        ],
        'creatif' => [
            'performance' => 0.30,
            'graphics' => 0.25,
            'ram' => 0.20,
            'storage' => 0.15,
            'battery' => 0.10,
        ],
        'all' => [
            'performance' => 0.25,
            'battery' => 0.20,
            'graphics' => 0.20,
            'ram' => 0.15,
            'storage' => 0.10,
            'weight' => 0.10,
        ],
    ];

    /**
     * Obtenir les recommandations de laptops
     */
    public function getRecommendations(array $filters): array
    {
        $query = Laptop::with(['processor', 'graphicsCard']);

        // Appliquer les filtres
        if (!empty($filters['usage']) && $filters['usage'] !== 'all') {
            $query->where(function ($q) use ($filters) {
                $q->where('usage_type', $filters['usage'])
                  ->orWhere('usage_type', 'all');
            });
        }

        if (!empty($filters['budget_min'])) {
            $query->where('price', '>=', $filters['budget_min']);
        }

        if (!empty($filters['budget_max'])) {
            $query->where('price', '<=', $filters['budget_max']);
        }

        if (!empty($filters['brand'])) {
            $query->where('brand', $filters['brand']);
        }

        if (!empty($filters['storage'])) {
            switch ($filters['storage']) {
                case 'standard':
                    $query->whereBetween('storage_size', [256, 512]);
                    break;
                case 'confort':
                    $query->whereBetween('storage_size', [513, 1000]);
                    break;
                case 'large':
                    $query->where('storage_size', '>', 1000);
                    break;
            }
        }

        $laptops = $query->get();

        // Calculer le score pour chaque laptop
        $usage = $filters['usage'] ?? 'all';
        $laptops = $laptops->map(function ($laptop) use ($usage) {
            $laptop->match_score = $this->calculateScore($laptop, $usage);
            return $laptop;
        });

        // Trier par score décroissant
        $sorted = $laptops->sortByDesc('match_score')->values();

        // Séparer Top 3 et autres
        $top3 = $sorted->take(3);
        $others = $sorted->slice(3)->values();

        return [
            'top3' => $top3,
            'others' => $others,
            'total' => $laptops->count(),
        ];
    }

    /**
     * Calculer le score d'un laptop selon l'usage
     */
    private function calculateScore(Laptop $laptop, string $usage): int
    {
        $weights = self::WEIGHTS[$usage] ?? self::WEIGHTS['all'];
        $score = 0;

        // Performance (0-100)
        if (isset($weights['performance'])) {
            $score += $laptop->performance_score * $weights['performance'];
        }

        // Graphics (0-100)
        if (isset($weights['graphics'])) {
            $graphicsScore = $laptop->graphicsCard?->performance_score ?? 30;
            $score += $graphicsScore * $weights['graphics'];
        }

        // RAM (normalisé 0-100)
        if (isset($weights['ram'])) {
            $ramScore = min(100, ($laptop->ram_size / 64) * 100);
            $score += $ramScore * $weights['ram'];
        }

        // Storage (normalisé 0-100)
        if (isset($weights['storage'])) {
            $storageScore = min(100, ($laptop->storage_size / 2000) * 100);
            $score += $storageScore * $weights['storage'];
        }

        // Battery (normalisé 0-100)
        if (isset($weights['battery'])) {
            $batteryScore = min(100, ($laptop->battery_life / 20) * 100);
            $score += $batteryScore * $weights['battery'];
        }

        // Weight (inversé - plus léger = meilleur)
        if (isset($weights['weight'])) {
            $weightScore = max(0, 100 - (($laptop->weight - 1) / 2) * 100);
            $score += $weightScore * $weights['weight'];
        }

        return round($score);
    }

    /**
     * Comparer deux laptops (Duel Technique)
     */
    public function compareLaptops(Laptop $laptop1, Laptop $laptop2): array
    {
        $criteria = [
            'price' => [
                'label' => 'Prix',
                'laptop1' => $laptop1->price,
                'laptop2' => $laptop2->price,
                'winner' => $laptop1->price <= $laptop2->price ? 1 : 2,
                'format' => 'price',
            ],
            'performance' => [
                'label' => 'Performance',
                'laptop1' => $laptop1->performance_score,
                'laptop2' => $laptop2->performance_score,
                'winner' => $laptop1->performance_score >= $laptop2->performance_score ? 1 : 2,
                'format' => 'score',
            ],
            'battery' => [
                'label' => 'Autonomie',
                'laptop1' => $laptop1->battery_life,
                'laptop2' => $laptop2->battery_life,
                'winner' => $laptop1->battery_life >= $laptop2->battery_life ? 1 : 2,
                'format' => 'hours',
            ],
            'weight' => [
                'label' => 'Poids',
                'laptop1' => $laptop1->weight,
                'laptop2' => $laptop2->weight,
                'winner' => $laptop1->weight <= $laptop2->weight ? 1 : 2,
                'format' => 'kg',
            ],
            'ram' => [
                'label' => 'RAM',
                'laptop1' => $laptop1->ram_size,
                'laptop2' => $laptop2->ram_size,
                'winner' => $laptop1->ram_size >= $laptop2->ram_size ? 1 : 2,
                'format' => 'gb',
            ],
            'storage' => [
                'label' => 'Stockage',
                'laptop1' => $laptop1->storage_size,
                'laptop2' => $laptop2->storage_size,
                'winner' => $laptop1->storage_size >= $laptop2->storage_size ? 1 : 2,
                'format' => 'gb',
            ],
            'screen' => [
                'label' => 'Écran',
                'laptop1' => $laptop1->screen_size,
                'laptop2' => $laptop2->screen_size,
                'winner' => $laptop1->screen_size >= $laptop2->screen_size ? 1 : 2,
                'format' => 'inch',
            ],
        ];

        // Compter les victoires
        $wins1 = collect($criteria)->where('winner', 1)->count();
        $wins2 = collect($criteria)->where('winner', 2)->count();

        return [
            'laptop1' => $laptop1,
            'laptop2' => $laptop2,
            'criteria' => $criteria,
            'wins' => [
                'laptop1' => $wins1,
                'laptop2' => $wins2,
            ],
            'verdict' => $wins1 > $wins2 ? 1 : ($wins2 > $wins1 ? 2 : 0),
        ];
    }
}