<?php

namespace Database\Seeders;

use App\Models\Processor;
use Illuminate\Database\Seeder;

class ProcessorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $processors = [
            // Intel - Haute performance
            [
                'name' => 'Core i9-14900HX',
                'brand' => 'Intel',
                'model' => '14900HX',
                'cores' => 24,
                'threads' => 32,
                'base_clock' => 2.20,
                'boost_clock' => 5.80,
                'tdp' => 55,
                'socket' => 'BGA1964',
                'performance_score' => 100,
            ],
            [
                'name' => 'Core i7-14700HX',
                'brand' => 'Intel',
                'model' => '14700HX',
                'cores' => 20,
                'threads' => 28,
                'base_clock' => 2.10,
                'boost_clock' => 5.50,
                'tdp' => 55,
                'socket' => 'BGA1964',
                'performance_score' => 85,
            ],
            [
                'name' => 'Core i5-13500H',
                'brand' => 'Intel',
                'model' => '13500H',
                'cores' => 12,
                'threads' => 16,
                'base_clock' => 2.60,
                'boost_clock' => 4.70,
                'tdp' => 45,
                'socket' => 'BGA1744',
                'performance_score' => 60,
            ],
            [
                'name' => 'Core Ultra 7 155H',
                'brand' => 'Intel',
                'model' => '155H',
                'cores' => 16,
                'threads' => 22,
                'base_clock' => 1.40,
                'boost_clock' => 4.80,
                'tdp' => 28,
                'socket' => 'BGA2049',
                'performance_score' => 65,
            ],
            
            // AMD - Haute performance
            [
                'name' => 'Ryzen 9 7945HX',
                'brand' => 'AMD',
                'model' => '7945HX',
                'cores' => 16,
                'threads' => 32,
                'base_clock' => 2.50,
                'boost_clock' => 5.40,
                'tdp' => 55,
                'socket' => 'FL1',
                'performance_score' => 95,
            ],
            [
                'name' => 'Ryzen 7 7840HS',
                'brand' => 'AMD',
                'model' => '7840HS',
                'cores' => 8,
                'threads' => 16,
                'base_clock' => 3.80,
                'boost_clock' => 5.10,
                'tdp' => 35,
                'socket' => 'FP7r2',
                'performance_score' => 70,
            ],
            [
                'name' => 'Ryzen 7 7840U',
                'brand' => 'AMD',
                'model' => '7840U',
                'cores' => 8,
                'threads' => 16,
                'base_clock' => 3.30,
                'boost_clock' => 5.10,
                'tdp' => 28,
                'socket' => 'FP7r2',
                'performance_score' => 50,
            ],
            [
                'name' => 'Ryzen 5 5500U',
                'brand' => 'AMD',
                'model' => '5500U',
                'cores' => 6,
                'threads' => 12,
                'base_clock' => 2.10,
                'boost_clock' => 4.00,
                'tdp' => 15,
                'socket' => 'FP6',
                'performance_score' => 25,
            ],
            
            // Apple Silicon
            [
                'name' => 'M3 Pro',
                'brand' => 'Apple',
                'model' => 'M3 Pro',
                'cores' => 12,
                'threads' => 12,
                'base_clock' => 3.00,
                'boost_clock' => 4.00,
                'tdp' => 30,
                'socket' => 'Apple',
                'performance_score' => 80,
            ],
            [
                'name' => 'M3',
                'brand' => 'Apple',
                'model' => 'M3',
                'cores' => 8,
                'threads' => 8,
                'base_clock' => 3.00,
                'boost_clock' => 4.00,
                'tdp' => 22,
                'socket' => 'Apple',
                'performance_score' => 55,
            ],
        ];

        foreach ($processors as $processor) {
            Processor::create($processor);
        }
    }
}
