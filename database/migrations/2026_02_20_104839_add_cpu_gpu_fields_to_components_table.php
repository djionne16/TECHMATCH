<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('components', function (Blueprint $table) {
            // Champs processeur
            $table->integer('cores')->nullable()->after('tdp');
            $table->integer('threads')->nullable()->after('cores');
            $table->decimal('base_clock', 4, 2)->nullable()->after('threads');
            $table->decimal('boost_clock', 4, 2)->nullable()->after('base_clock');
            
            // Champs GPU
            $table->integer('vram')->nullable()->after('boost_clock');
            $table->string('vram_type')->nullable()->after('vram');
        });
    }

    public function down(): void
    {
        Schema::table('components', function (Blueprint $table) {
            $table->dropColumn(['cores', 'threads', 'base_clock', 'boost_clock', 'vram', 'vram_type']);
        });
    }
};