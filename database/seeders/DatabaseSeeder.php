<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            ProcessorSeeder::class,
            GraphicsCardSeeder::class,
            LaptopSeeder::class,
            ComponentSeeder::class,
        ]);
        
        $this->command->info('✅ Base de données TechMatch remplie avec succès !');
        $this->command->info('   - 10 processeurs');
        $this->command->info('   - 10 cartes graphiques');
        $this->command->info('   - 10 laptops');
        $this->command->info('   - 20+ composants pour le mode Expert');
    }
}
