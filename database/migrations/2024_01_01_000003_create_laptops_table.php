<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('laptops', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('brand'); // Apple, ASUS, HP, Lenovo, Dell, etc.
            $table->decimal('price', 10, 2);
            $table->enum('usage_type', ['gaming', 'bureautique', 'creatif', 'all'])->default('all');
            
            // Relations
            $table->foreignId('processor_id')->nullable()->constrained('processors')->nullOnDelete();
            $table->foreignId('graphics_card_id')->nullable()->constrained('graphics_cards')->nullOnDelete();
            
            // Spécifications
            $table->integer('ram_size'); // Go
            $table->string('ram_type')->default('DDR4'); // DDR4, DDR5
            $table->integer('storage_size'); // Go
            $table->string('storage_type')->default('SSD'); // SSD, HDD, NVMe
            $table->decimal('screen_size', 4, 1); // Pouces
            $table->string('screen_type')->nullable(); // IPS, OLED, Mini-LED
            $table->integer('battery_life'); // Heures
            $table->decimal('weight', 4, 2); // Kg
            
            // Scores
            $table->integer('performance_score')->default(50); // 0-100
            
            // Médias
            $table->string('image_url')->nullable();
            $table->text('description')->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('laptops');
    }
};
