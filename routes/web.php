<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\LaptopController;
use App\Http\Controllers\ComponentController;
use App\Http\Controllers\ExpertController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| TechMatch Routes
|--------------------------------------------------------------------------
*/

// Page d'accueil
Route::get('/', [HomeController::class, 'index'])->name('home');

// ===== MODE NOVICE =====
Route::prefix('novice')->name('novice.')->group(function () {
    // Liste des laptops avec filtres
    Route::get('/', [LaptopController::class, 'index'])->name('index');
    
    // Détails d'un laptop
    Route::get('/laptop/{laptop}', [LaptopController::class, 'show'])->name('show');
    
    // Comparaison (Duel Technique)
    Route::post('/compare', [LaptopController::class, 'compare'])->name('compare');
});

// ===== MODE EXPERT =====
/*Route::prefix('expert')->name('expert.')->group(function () {
    // Configurateur principal
    Route::get('/', [ComponentController::class, 'index'])->name('index');
    
    // API pour récupérer les composants par type
    Route::get('/components/{type}', [ComponentController::class, 'byType'])->name('components.type');
    
    // Vérification de compatibilité
    Route::post('/compatibility', [ComponentController::class, 'checkCompatibility'])->name('compatibility');
    
    // Calcul du prix total
    Route::post('/calculate', [ComponentController::class, 'calculateTotal'])->name('calculate');
    
    // Page récapitulatif
    Route::get('/summary', [ComponentController::class, 'summary'])->name('summary');
});*/

Route::get('/expert', [ExpertController::class, 'index'])->name('expert.index');
Route::post('/expert/generate-pdf', [App\Http\Controllers\ExpertController::class, 'generatePDF'])->name('expert.generatePDF');
Route::post('/expert/check-compatibility', [ExpertController::class, 'checkCompatibility'])->name('expert.check-compatibility');

//Route::post('/expert/generate-pdf', [App\Http\Controllers\ExpertController::class, 'generatePDF'])->name('expert.generatePDF');

// ===== API PUBLIQUE =====
Route::prefix('api')->group(function () {
    // Recherche globale
    Route::get('/search', function () {
        // TODO: Implémenter la recherche
        return response()->json(['results' => []]);
    })->name('api.search');
});
