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
        Schema::create('components', function (Blueprint $table) {
            $table->id();
            $table->enum('type', [
                'processor',
                'motherboard',
                'gpu',
                'ram',
                'storage',
                'psu',
                'case',
                'cooling'
            ]);
            $table->string('name');
            $table->string('brand');
            $table->string('model')->nullable();
            $table->decimal('price', 10, 2);
            $table->json('specs')->nullable(); // Spécifications détaillées en JSON
            $table->string('socket')->nullable(); // Pour CPU et Carte Mère
            $table->string('chipset')->nullable(); // Pour Carte Mère
            $table->string('form_factor')->nullable(); // ATX, mATX, ITX
            $table->integer('tdp')->nullable(); // Consommation en watts
            $table->string('image_url')->nullable();
            $table->timestamps();
            
            // Index pour les recherches fréquentes
            $table->index('type');
            $table->index('socket');
            $table->index('brand');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('components');
    }
};
