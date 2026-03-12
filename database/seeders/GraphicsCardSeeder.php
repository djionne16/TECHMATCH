<?php

namespace Database\Seeders;

use App\Models\GraphicsCard;
use Illuminate\Database\Seeder;

class GraphicsCardSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $cards = [
            // NVIDIA - Haute performance
            [
                'name' => 'GeForce RTX 4090 Mobile',
                'brand' => 'NVIDIA',
                'model' => 'RTX 4090',
                'vram' => 16,
                'vram_type' => 'GDDR6',
                'tdp' => 150,
                'performance_score' => 100,
            ],
            [
                'name' => 'GeForce RTX 4080 Mobile',
                'brand' => 'NVIDIA',
                'model' => 'RTX 4080',
                'vram' => 12,
                'vram_type' => 'GDDR6',
                'tdp' => 150,
                'performance_score' => 90,
            ],
            [
                'name' => 'GeForce RTX 4070 Mobile',
                'brand' => 'NVIDIA',
                'model' => 'RTX 4070',
                'vram' => 8,
                'vram_type' => 'GDDR6',
                'tdp' => 115,
                'performance_score' => 75,
            ],
            [
                'name' => 'GeForce RTX 4060 Mobile',
                'brand' => 'NVIDIA',
                'model' => 'RTX 4060',
                'vram' => 8,
                'vram_type' => 'GDDR6',
                'tdp' => 85,
                'performance_score' => 60,
            ],
            [
                'name' => 'GeForce RTX 3060 Mobile',
                'brand' => 'NVIDIA',
                'model' => 'RTX 3060',
                'vram' => 6,
                'vram_type' => 'GDDR6',
                'tdp' => 75,
                'performance_score' => 45,
            ],
            
            // AMD
            [
                'name' => 'Radeon RX 7900M',
                'brand' => 'AMD',
                'model' => 'RX 7900M',
                'vram' => 16,
                'vram_type' => 'GDDR6',
                'tdp' => 180,
                'performance_score' => 85,
            ],
            [
                'name' => 'Radeon RX 7600M',
                'brand' => 'AMD',
                'model' => 'RX 7600M',
                'vram' => 8,
                'vram_type' => 'GDDR6',
                'tdp' => 75,
                'performance_score' => 50,
            ],
            
            // Intégrés
            [
                'name' => 'Radeon 780M',
                'brand' => 'AMD',
                'model' => '780M',
                'vram' => 0,
                'vram_type' => 'Shared',
                'tdp' => 15,
                'performance_score' => 25,
            ],
            [
                'name' => 'Intel Arc Graphics',
                'brand' => 'Intel',
                'model' => 'Arc',
                'vram' => 0,
                'vram_type' => 'Shared',
                'tdp' => 15,
                'performance_score' => 20,
            ],
            [
                'name' => 'Apple M3 GPU (10-core)',
                'brand' => 'Apple',
                'model' => 'M3',
                'vram' => 0,
                'vram_type' => 'Unified',
                'tdp' => 22,
                'performance_score' => 35,
            ],
        ];

        foreach ($cards as $card) {
            GraphicsCard::create($card);
        }
    }
}
