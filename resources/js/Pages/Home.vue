<template>
    <AppLayout>
        <div class="min-h-[calc(100vh-4rem)] flex flex-col items-center justify-center px-4">
            <!-- Hero Section -->
            <div class="text-center max-w-4xl mx-auto mb-16 animate-fade-in">
                <h1 class="text-4xl md:text-6xl font-bold font-display mb-6">
                    Trouvez l'ordinateur parfait pour 
                    <span class="text-gradient-novice">VOS</span> besoins
                </h1>
                <p class="text-xl text-gray-400">
                    Deux méthodes, un seul objectif : la machine de vos rêves.
                </p>
            </div>

            <!-- Mode Selector -->
            <div class="grid md:grid-cols-2 gap-6 md:gap-8 w-full max-w-4xl animate-slide-up">
                <!-- Mode Novice -->
                <Link 
                    href="/novice"
                    class="group card card-hover p-8 text-center cursor-pointer 
                           hover:border-novice-primary/50 hover:shadow-glow-cyan"
                >
                    <div class="mb-6">
                        <div class="w-20 h-20 mx-auto bg-novice-primary/10 rounded-2xl 
                                    flex items-center justify-center
                                    group-hover:bg-novice-primary/20 transition-colors">
                            <SparklesIcon class="w-10 h-10 text-novice-primary" />
                        </div>
                    </div>
                    
                    <h2 class="text-2xl font-bold font-display mb-4 text-white 
                               group-hover:text-novice-primary transition-colors">
                        Mode Novice
                    </h2>
                    
                    <p class="text-gray-400 mb-6">
                        Je veux être guidé simplement par mon usage (Jeu, Travail...).
                    </p>

                    <div class="flex items-center justify-center gap-2 text-novice-primary font-semibold">
                        <span>Commencer</span>
                        <ArrowRightIcon class="w-5 h-5 group-hover:translate-x-1 transition-transform" />
                    </div>
                </Link>

                <!-- Mode Expert -->
                <Link 
                    href="/expert"
                    class="group card card-hover p-8 text-center cursor-pointer 
                           hover:border-expert-primary/50 hover:shadow-glow-violet"
                >
                    <div class="mb-6">
                        <div class="w-20 h-20 mx-auto bg-expert-primary/10 rounded-2xl 
                                    flex items-center justify-center
                                    group-hover:bg-expert-primary/20 transition-colors">
                            <CpuChipIcon class="w-10 h-10 text-expert-primary" />
                        </div>
                    </div>
                    
                    <h2 class="text-2xl font-bold font-display mb-4 text-white 
                               group-hover:text-expert-primary transition-colors">
                        Mode Expert
                    </h2>
                    
                    <p class="text-gray-400 mb-6">
                        Je connais le matériel, je veux configurer composant par composant.
                    </p>

                    <div class="flex items-center justify-center gap-2 text-expert-primary font-semibold">
                        <span>Commencer</span>
                        <ArrowRightIcon class="w-5 h-5 group-hover:translate-x-1 transition-transform" />
                    </div>
                </Link>
            </div>

            <!-- Features Section -->
            <div class="mt-20 grid grid-cols-1 md:grid-cols-3 gap-8 w-full max-w-5xl">
                <div class="text-center">
                    <div class="w-12 h-12 mx-auto bg-success/10 rounded-xl flex items-center justify-center mb-4">
                        <CheckBadgeIcon class="w-6 h-6 text-success" />
                    </div>
                    <h3 class="font-semibold text-white mb-2">Recommandations fiables</h3>
                    <p class="text-sm text-gray-400">Algorithme de scoring basé sur vos critères réels</p>
                </div>

                <div class="text-center">
                    <div class="w-12 h-12 mx-auto bg-novice-primary/10 rounded-xl flex items-center justify-center mb-4">
                        <ScaleIcon class="w-6 h-6 text-novice-primary" />
                    </div>
                    <h3 class="font-semibold text-white mb-2">Comparaison visuelle</h3>
                    <p class="text-sm text-gray-400">Duel technique pour voir les différences instantanément</p>
                </div>

                <div class="text-center">
                    <div class="w-12 h-12 mx-auto bg-expert-primary/10 rounded-xl flex items-center justify-center mb-4">
                        <WrenchScrewdriverIcon class="w-6 h-6 text-expert-primary" />
                    </div>
                    <h3 class="font-semibold text-white mb-2">Configuration sur mesure</h3>
                    <p class="text-sm text-gray-400">Créez votre machine idéale pièce par pièce</p>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';
import AppLayout from '@/Components/Layout/AppLayout.vue';
import { 
    SparklesIcon, 
    CpuChipIcon,
    ArrowRightIcon,
    CheckBadgeIcon,
    ScaleIcon,
    WrenchScrewdriverIcon
} from '@heroicons/vue/24/outline';
</script>
