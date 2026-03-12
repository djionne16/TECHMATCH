<template>
    <AppLayout>
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <!-- En-tête -->
            <div class="flex items-center justify-between mb-8">
                <h1 class="text-2xl font-bold text-white">Comparaison des modèles</h1>
                <button @click="goBack" class="text-gray-400 hover:text-white">
                    <XMarkIcon class="w-6 h-6" />
                </button>
            </div>

            <!-- Images et noms des laptops -->
            <div class="grid grid-cols-2 gap-6 mb-8">
                <!-- Laptop 1 -->
                <div class="text-center">
                    <div class="bg-tech-card rounded-xl p-4 mb-4">
                        <img 
                            :src="laptops[0].image_url || '/images/laptop-placeholder.jpg'" 
                            :alt="laptops[0].name"
                            class="w-full h-40 object-cover rounded-lg"
                        />
                    </div>
                    <h2 class="text-lg font-bold text-white">{{ laptops[0].name }}</h2>
                    <span 
                        v-if="comparison.verdict === 1 || isRecommended(0)"
                        class="inline-flex items-center gap-1 mt-2 px-3 py-1 bg-green-500 text-white text-sm font-medium rounded-full"
                    >
                        ⭐ Recommandé
                    </span>
                </div>

                <!-- Laptop 2 -->
                <div class="text-center">
                    <div class="bg-tech-card rounded-xl p-4 mb-4">
                        <img 
                            :src="laptops[1].image_url || '/images/laptop-placeholder.jpg'" 
                            :alt="laptops[1].name"
                            class="w-full h-40 object-cover rounded-lg"
                        />
                    </div>
                    <h2 class="text-lg font-bold text-white">{{ laptops[1].name }}</h2>
                    <span 
                        v-if="comparison.verdict === 2"
                        class="inline-flex items-center gap-1 mt-2 px-3 py-1 bg-green-500 text-white text-sm font-medium rounded-full"
                    >
                        ⭐ Recommandé
                    </span>
                </div>
            </div>

            <!-- Tableau de comparaison -->
            <div class="space-y-4">
                <!-- Prix -->
                <ComparisonRow 
                    icon="€"
                    label="Prix"
                    :value1="formatPrice(laptops[0].price)"
                    :value2="formatPrice(laptops[1].price)"
                    :winner="comparison.criteria.price?.winner"
                    :highlight-winner="true"
                />

                <!-- Poids -->
                <ComparisonRow 
                    icon="weight"
                    label="Poids"
                    :value1="laptops[0].weight + ' kg'"
                    :value2="laptops[1].weight + ' kg'"
                    :winner="comparison.criteria.weight?.winner"
                    :badge1="getWeightBadge(laptops[0].weight)"
                />

                <!-- Autonomie -->
                <ComparisonRow 
                    icon="battery"
                    label="Autonomie"
                    :value1="laptops[0].battery_life + 'h'"
                    :value2="laptops[1].battery_life + 'h'"
                    :winner="comparison.criteria.battery?.winner"
                    :show-bar="true"
                    :bar-value1="laptops[0].battery_life"
                    :bar-value2="laptops[1].battery_life"
                    :bar-max="24"
                />

                <!-- Écran -->
                <ComparisonRow 
                    icon="screen"
                    label="Écran"
                    :value1="laptops[0].screen_size + ' pouces'"
                    :value2="laptops[1].screen_size + ' pouces'"
                    :winner="comparison.criteria.screen?.winner"
                    :subtitle1="getScreenDescription(laptops[0].screen_size)"
                    :subtitle2="getScreenDescription(laptops[1].screen_size)"
                />

                <!-- Processeur -->
                <ComparisonRow 
                    icon="cpu"
                    label="Puissance Processeur"
                    :value1="laptops[0].processor?.name || 'N/A'"
                    :value2="laptops[1].processor?.name || 'N/A'"
                    :winner="comparison.criteria.performance?.winner"
                    :subtitle1="'Score: ' + (laptops[0].processor?.performance_score || 0) + '/100'"
                    :subtitle2="'Score: ' + (laptops[1].processor?.performance_score || 0) + '/100'"
                />

                <!-- Carte graphique -->
                <ComparisonRow 
                    icon="gpu"
                    label="CARTE GRAPHIQUE"
                    :value1="laptops[0].graphics_card?.name || 'Intégrée'"
                    :value2="laptops[1].graphics_card?.name || 'Intégrée'"
                />

                <!-- RAM -->
                <ComparisonRow 
                    icon="ram"
                    label="RAM"
                    :value1="laptops[0].ram_size + ' Go ' + laptops[0].ram_type"
                    :value2="laptops[1].ram_size + ' Go ' + laptops[1].ram_type"
                    :winner="comparison.criteria.ram?.winner"
                />

                <!-- Stockage -->
                <ComparisonRow 
                    icon="storage"
                    label="Stockage"
                    :value1="formatStorage(laptops[0].storage_size) + ' ' + laptops[0].storage_type"
                    :value2="formatStorage(laptops[1].storage_size) + ' ' + laptops[1].storage_type"
                    :winner="comparison.criteria.storage?.winner"
                />
            </div>

            <!-- Badges de conclusion -->
            <div class="grid grid-cols-2 gap-6 mt-8">
                <div class="border border-novice-primary/30 rounded-xl p-4 text-center">
                    <p class="text-novice-primary font-medium">{{ getConclusion(0) }}</p>
                    <p class="text-novice-primary/70 text-sm">{{ getConclusionSubtitle(0) }}</p>
                </div>
                <div class="border border-novice-primary/30 rounded-xl p-4 text-center">
                    <p class="text-novice-primary font-medium">{{ getConclusion(1) }}</p>
                    <p class="text-novice-primary/70 text-sm">{{ getConclusionSubtitle(1) }}</p>
                </div>
            </div>

            <!-- Bouton retour -->
            <div class="mt-8 text-center">
                <button @click="goBack" class="btn btn-novice gap-2">
                    <ArrowLeftIcon class="w-5 h-5" />
                    Revenir à la page
                </button>
            </div>
        </div>
    </AppLayout>
</template>

<script setup>
import { router } from '@inertiajs/vue3';
import AppLayout from '@/Components/Layout/AppLayout.vue';
import ComparisonRow from '@/Components/Comparison/ComparisonRow.vue';
import { XMarkIcon, ArrowLeftIcon } from '@heroicons/vue/24/outline';

const props = defineProps({
    laptops: {
        type: Array,
        required: true,
    },
    comparison: {
        type: Object,
        required: true,
    },
});

const formatPrice = (price) => {
    return new Intl.NumberFormat('fr-FR', {
        style: 'currency',
        currency: 'EUR',
        minimumFractionDigits: 0,
    }).format(price);
};

const formatStorage = (size) => {
    return size >= 1000 ? (size / 1000) + ' To' : size + ' Go';
};

const getWeightBadge = (weight) => {
    if (weight <= 1.3) return { text: '🪶 Plume', color: 'green' };
    if (weight <= 1.8) return { text: 'Léger', color: 'blue' };
    return null;
};

const getScreenDescription = (size) => {
    if (size <= 13.5) return 'Compact (Facile à transporter)';
    if (size <= 15) return 'Confortable';
    return 'Grand écran';
};

const isRecommended = (index) => {
    // Le laptop avec le meilleur score global
    return props.laptops[index].match_score > props.laptops[1 - index].match_score;
};

const getConclusion = (index) => {
    const laptop = props.laptops[index];
    const other = props.laptops[1 - index];
    
    if (laptop.battery_life > other.battery_life && laptop.weight < other.weight) {
        return 'Meilleure autonomie de sa catégorie';
    }
    if (laptop.price < other.price) {
        return 'Le choix malin';
    }
    if (laptop.performance_score > other.performance_score) {
        return 'Plus performant';
    }
    return 'Bon rapport qualité/prix';
};

const getConclusionSubtitle = (index) => {
    const laptop = props.laptops[index];
    const other = props.laptops[1 - index];
    
    if (laptop.weight < other.weight) {
        return 'Idéal pour bouger';
    }
    if (laptop.price < other.price) {
        return 'Économique';
    }
    return '';
};

const goBack = () => {
    router.get('/novice');
};
</script>