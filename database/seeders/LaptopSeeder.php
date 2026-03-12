<?php

namespace Database\Seeders;

use App\Models\Laptop;
use App\Models\Processor;
use App\Models\GraphicsCard;
use Illuminate\Database\Seeder;

class LaptopSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Récupérer les processeurs et cartes graphiques
        $processors = Processor::all()->keyBy('name');
        $gpus = GraphicsCard::all()->keyBy('name');

        $laptops = [
            // ===== LAPTOPS DE LA MAQUETTE NOVICE =====
            
            // Laptop Ultra-Léger (LE MEILLEUR CHOIX pour bureautique)
            [
                'name' => 'Laptop Ultra-Léger',
                'brand' => 'ASUS',
                'price' => 1199.00,
                'usage_type' => 'bureautique',
                'processor_id' => $processors['Ryzen 7 7840U']->id ?? null,
                'graphics_card_id' => $gpus['Radeon 780M']->id ?? null,
                'ram_size' => 16,
                'ram_type' => 'DDR5',
                'storage_size' => 512,
                'storage_type' => 'NVMe',
                'screen_size' => 13.3,
                'screen_type' => 'IPS',
                'battery_life' => 18,
                'weight' => 1.1,
                'performance_score' => 28,
                'description' => 'Ultra-portable avec une autonomie exceptionnelle. Idéal pour les déplacements.',
            ],
            
            // Laptop Gaming Performance
            [
                'name' => 'Laptop Gaming Performance',
                'brand' => 'MSI',
                'price' => 1299.00,
                'usage_type' => 'gaming',
                'processor_id' => $processors['Ryzen 7 7840HS']->id ?? null,
                'graphics_card_id' => $gpus['GeForce RTX 4060 Mobile']->id ?? null,
                'ram_size' => 16,
                'ram_type' => 'DDR5',
                'storage_size' => 512,
                'storage_type' => 'NVMe',
                'screen_size' => 15.6,
                'screen_type' => 'IPS',
                'battery_life' => 6,
                'weight' => 2.1,
                'performance_score' => 41,
                'description' => 'Excellent rapport qualité/prix pour le gaming en 1080p.',
            ],
            
            // Laptop Multimédia
            [
                'name' => 'Laptop Multimédia',
                'brand' => 'HP',
                'price' => 699.00,
                'usage_type' => 'all',
                'processor_id' => $processors['Ryzen 5 5500U']->id ?? null,
                'graphics_card_id' => $gpus['Radeon 780M']->id ?? null,
                'ram_size' => 16,
                'ram_type' => 'DDR4',
                'storage_size' => 512,
                'storage_type' => 'SSD',
                'screen_size' => 15.6,
                'screen_type' => 'IPS',
                'battery_life' => 12,
                'weight' => 1.6,
                'performance_score' => 18,
                'description' => 'Polyvalent et abordable pour les usages quotidiens.',
            ],
            
            // Laptop Gaming Ultimate
            [
                'name' => 'Laptop Gaming Ultimate',
                'brand' => 'ASUS',
                'price' => 3499.00,
                'usage_type' => 'gaming',
                'processor_id' => $processors['Core i9-14900HX']->id ?? null,
                'graphics_card_id' => $gpus['GeForce RTX 4090 Mobile']->id ?? null,
                'ram_size' => 64,
                'ram_type' => 'DDR5',
                'storage_size' => 2000,
                'storage_type' => 'NVMe',
                'screen_size' => 18.0,
                'screen_type' => 'Mini-LED',
                'battery_life' => 4,
                'weight' => 3.2,
                'performance_score' => 100,
                'description' => 'La puissance absolue. Aucun compromis pour les gamers hardcore.',
            ],
            
            // Laptop Workstation Elite
            [
                'name' => 'Laptop Workstation Elite',
                'brand' => 'Lenovo',
                'price' => 2199.00,
                'usage_type' => 'creatif',
                'processor_id' => $processors['Ryzen 9 7945HX']->id ?? null,
                'graphics_card_id' => $gpus['GeForce RTX 4070 Mobile']->id ?? null,
                'ram_size' => 64,
                'ram_type' => 'DDR5',
                'storage_size' => 1000,
                'storage_type' => 'NVMe',
                'screen_size' => 16.0,
                'screen_type' => 'Mini-LED',
                'battery_life' => 7,
                'weight' => 2.2,
                'performance_score' => 75,
                'description' => 'Station de travail mobile pour les professionnels créatifs.',
            ],
            
            // Laptop Gaming Beast
            [
                'name' => 'Laptop Gaming Beast',
                'brand' => 'Acer',
                'price' => 2499.00,
                'usage_type' => 'gaming',
                'processor_id' => $processors['Core i7-14700HX']->id ?? null,
                'graphics_card_id' => $gpus['GeForce RTX 4080 Mobile']->id ?? null,
                'ram_size' => 32,
                'ram_type' => 'DDR5',
                'storage_size' => 1000,
                'storage_type' => 'NVMe',
                'screen_size' => 17.3,
                'screen_type' => 'IPS',
                'battery_life' => 5,
                'weight' => 2.5,
                'performance_score' => 67,
                'description' => 'Monstre de puissance pour les gamers hardcore.',
            ],
            
            // ===== LAPTOPS SUPPLÉMENTAIRES =====
            
            // MacBook Air
            [
                'name' => 'MacBook Air M3',
                'brand' => 'Apple',
                'price' => 1299.00,
                'usage_type' => 'bureautique',
                'processor_id' => $processors['M3']->id ?? null,
                'graphics_card_id' => $gpus['Apple M3 GPU (10-core)']->id ?? null,
                'ram_size' => 16,
                'ram_type' => 'Unified',
                'storage_size' => 512,
                'storage_type' => 'NVMe',
                'screen_size' => 13.6,
                'screen_type' => 'Liquid Retina',
                'battery_life' => 18,
                'weight' => 1.24,
                'performance_score' => 55,
                'description' => 'Élégance et puissance silencieuse avec la puce Apple M3.',
            ],
            
            // MacBook Pro
            [
                'name' => 'MacBook Pro 14"',
                'brand' => 'Apple',
                'price' => 2499.00,
                'usage_type' => 'creatif',
                'processor_id' => $processors['M3 Pro']->id ?? null,
                'graphics_card_id' => $gpus['Apple M3 GPU (10-core)']->id ?? null,
                'ram_size' => 18,
                'ram_type' => 'Unified',
                'storage_size' => 512,
                'storage_type' => 'NVMe',
                'screen_size' => 14.2,
                'screen_type' => 'Liquid Retina XDR',
                'battery_life' => 17,
                'weight' => 1.55,
                'performance_score' => 80,
                'description' => 'Le choix des professionnels créatifs avec écran XDR.',
            ],
            
            // Laptop Budget
            [
                'name' => 'Laptop Essentiel',
                'brand' => 'Dell',
                'price' => 549.00,
                'usage_type' => 'bureautique',
                'processor_id' => $processors['Ryzen 5 5500U']->id ?? null,
                'graphics_card_id' => $gpus['Radeon 780M']->id ?? null,
                'ram_size' => 8,
                'ram_type' => 'DDR4',
                'storage_size' => 256,
                'storage_type' => 'SSD',
                'screen_size' => 15.6,
                'screen_type' => 'IPS',
                'battery_life' => 8,
                'weight' => 1.8,
                'performance_score' => 15,
                'description' => 'L\'essentiel pour le travail et les études à petit prix.',
            ],
            
            // Laptop Gaming Entrée de gamme
            [
                'name' => 'Laptop Gaming Start',
                'brand' => 'Lenovo',
                'price' => 899.00,
                'usage_type' => 'gaming',
                'processor_id' => $processors['Core i5-13500H']->id ?? null,
                'graphics_card_id' => $gpus['GeForce RTX 3060 Mobile']->id ?? null,
                'ram_size' => 16,
                'ram_type' => 'DDR4',
                'storage_size' => 512,
                'storage_type' => 'NVMe',
                'screen_size' => 15.6,
                'screen_type' => 'IPS',
                'battery_life' => 5,
                'weight' => 2.3,
                'performance_score' => 35,
                'description' => 'Premier pas dans le gaming PC sans se ruiner.',
            ],
        ];

        foreach ($laptops as $laptop) {
            Laptop::create($laptop);
        }
    }
}
