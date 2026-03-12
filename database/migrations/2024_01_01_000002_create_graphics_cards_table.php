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
        Schema::create('graphics_cards', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('brand'); // NVIDIA, AMD, Intel
            $table->string('model')->nullable();
            $table->integer('vram'); // Go
            $table->string('vram_type')->nullable(); // GDDR6, GDDR6X
            $table->integer('tdp')->nullable(); // Watts
            $table->integer('performance_score')->default(50); // 0-100
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('graphics_cards');
    }
};
