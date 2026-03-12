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
        Schema::create('processors', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('brand'); // AMD, Intel
            $table->string('model')->nullable();
            $table->integer('cores');
            $table->integer('threads');
            $table->decimal('base_clock', 4, 2); // GHz
            $table->decimal('boost_clock', 4, 2)->nullable(); // GHz
            $table->integer('tdp'); // Watts
            $table->string('socket')->nullable(); // LGA1700, AM5, etc.
            $table->integer('performance_score')->default(50); // 0-100
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('processors');
    }
};
