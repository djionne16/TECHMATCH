<template>
    <AppLayout>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <!-- Fil d'Ariane -->
            <Breadcrumb :items="breadcrumbItems" />
            <!-- En-tête -->
            <div class="mb-8">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-3xl font-bold font-display text-white">
                            {{ hasFilters ? 'Nos recommandations pour vous' : 'Tous nos ordinateurs portables' }}
                        </h1>
                        <p class="mt-2 text-gray-400">
                            {{ hasFilters 
                                ? `Top ${topRecommendations.length} meilleurs matches + ${laptops.length - topRecommendations.length} autre(s) correspondance(s)` 
                                : `${totalCount} ordinateurs disponibles` 
                            }}
                        </p>
                    </div>
                    <span class="badge badge-novice">
                        {{ totalCount }} résultats
                    </span>
                </div>
            </div>

            <!-- Barre de filtres -->
            <FilterBar 
                :filters="filters"
                :brands="brands"
                @update:filters="updateFilters"
            />

            <!-- Section Top 3 Recommandations -->
            <div v-if="hasFilters && topRecommendations.length > 0" class="mb-12">
                <div class="flex items-center gap-3 mb-6">
                    <span class="text-2xl">⭐</span>
                    <div>
                        <h2 class="text-xl font-bold text-white">Top {{ topRecommendations.length }} Recommandations</h2>
                        <p class="text-sm text-gray-400">Les produits qui correspondent le mieux à vos critères</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <LaptopCard
                        v-for="(laptop, index) in topRecommendations"
                        :key="laptop.id"
                        :laptop="laptop"
                        :is-best="index === 0"
                        :is-in-comparison="isInComparison(laptop.id)"
                        @toggle-comparison="toggleComparison"
                    />
                </div>
            </div>

            <!-- Autres résultats ou liste complète -->
            <div>
                <h2 v-if="hasFilters && otherLaptops.length > 0" class="text-xl font-bold text-white mb-6">
                    Autres correspondances
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <LaptopCard
                        v-for="laptop in displayedLaptops"
                        :key="laptop.id"
                        :laptop="laptop"
                        :is-in-comparison="isInComparison(laptop.id)"
                        @toggle-comparison="toggleComparison"
                    />
                </div>
            </div>

            <!-- Barre de comparaison flottante -->
            <!-- Barre de comparaison flottante -->
<Teleport to="body">
    <Transition
        enter-active-class="transition ease-out duration-300"
        enter-from-class="translate-y-full opacity-0"
        enter-to-class="translate-y-0 opacity-100"
        leave-active-class="transition ease-in duration-200"
        leave-from-class="translate-y-0 opacity-100"
        leave-to-class="translate-y-full opacity-0"
    >
        <div 
            v-if="comparisonList.length > 0"
            class="fixed bottom-0 left-0 right-0 bg-tech-card border-t border-tech-border 
                   shadow-2xl z-40"
        >
            <div class="max-w-7xl mx-auto px-4 py-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-4">
                        <!-- Produits sélectionnés -->
                        <div 
                            v-for="laptop in comparisonList" 
                            :key="laptop.id"
                            class="flex items-center gap-3 bg-tech-darker rounded-lg px-4 py-2"
                        >
                            <div class="w-12 h-12 bg-tech-card rounded flex items-center justify-center overflow-hidden">
                                <img 
                                    :src="laptop.image_url || 'https://images.unsplash.com/photo-1496181133206-80ce9b88a853?w=100'"
                                    :alt="laptop.name"
                                    class="w-full h-full object-cover"
                                />
                            </div>
                            <div>
                                <p class="text-sm font-medium text-white">{{ laptop.name }}</p>
                                <p class="text-xs text-novice-primary">{{ formatPrice(laptop.price) }}</p>
                            </div>
                            <button 
                                @click="toggleComparison(laptop)"
                                class="ml-2 text-gray-400 hover:text-white"
                            >
                                <XMarkIcon class="w-5 h-5" />
                            </button>
                        </div>

                        <!-- Placeholder si 1 seul sélectionné -->
                        <div 
                            v-if="comparisonList.length === 1"
                            class="flex items-center gap-3 border-2 border-dashed border-tech-border 
                                   rounded-lg px-4 py-2 text-gray-500"
                        >
                            <PlusIcon class="w-6 h-6" />
                            <span class="text-sm">Sélectionnez un 2ème produit</span>
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        <!-- Bouton vider -->
                        <button
                            @click="clearComparison"
                            class="px-4 py-2 text-sm text-gray-400 hover:text-white transition-all"
                        >
                            Vider
                        </button>

                        <!-- Bouton lancer la comparaison -->
                        <button
                            :disabled="comparisonList.length < 2"
                            :class="[
                                'btn gap-2',
                                comparisonList.length >= 2 
                                    ? 'btn-novice' 
                                    : 'bg-gray-600 text-gray-400 cursor-not-allowed'
                            ]"
                            @click="openComparison"
                        >
                            <ScaleIcon class="w-5 h-5" />
                            Lancer la comparaison
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </Transition>
</Teleport>

            <!-- Modal de comparaison -->
            <ComparisonModal 
                :is-open="showComparison"
                :laptop1="comparisonList[0]"
                :laptop2="comparisonList[1]"
                @close="showComparison = false"
            />
        </div>
    </AppLayout>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import { router } from '@inertiajs/vue3';
import AppLayout from '@/Components/Layout/AppLayout.vue';
import Breadcrumb from '@/Components/Navigation/Breadcrumb.vue';
import { HomeIcon } from '@heroicons/vue/24/outline';
import FilterBar from '@/Components/Filters/FilterBar.vue';
import LaptopCard from '@/Components/Cards/LaptopCard.vue';
import ComparisonModal from '@/Components/Comparison/ComparisonModal.vue';
import { 
    ComputerDesktopIcon, 
    XMarkIcon, 
    PlusIcon,
    ScaleIcon 
} from '@heroicons/vue/24/outline';

// Props
const props = defineProps({
    laptops: {
        type: Array,
        default: () => [],
    },
    topRecommendations: {
        type: Array,
        default: () => [],
    },
    filters: {
        type: Object,
        default: () => ({}),
    },
    brands: {
        type: Array,
        default: () => [],
    },
    totalCount: {
        type: Number,
        default: 0,
    },
});

// État local
const comparisonList = ref([]);
const showComparison = ref(false);
// Fil d'Ariane
const breadcrumbItems = [
    { label: 'Accueil', href: '/', icon: HomeIcon },
    { label: 'Mode Novice', href: '/novice' },
    { label: 'Nos PC Portables' },
];

// Charger la liste de comparaison depuis localStorage au montage
onMounted(() => {
    const stored = localStorage.getItem('comparisonList');
    if (stored) {
        try {
            const parsed = JSON.parse(stored);
            // Vérifier que les laptops existent dans la liste actuelle
            comparisonList.value = parsed.filter(storedLaptop => 
                props.laptops.some(l => l.id === storedLaptop.id)
            );
            // Mettre à jour localStorage si des laptops ont été filtrés
            localStorage.setItem('comparisonList', JSON.stringify(comparisonList.value));
        } catch (e) {
            comparisonList.value = [];
            localStorage.removeItem('comparisonList');
        }
    }
});

// Computed
const hasFilters = computed(() => {
    return props.filters.usage !== 'all' || 
           props.filters.budget_min || 
           props.filters.budget_max ||
           props.filters.brand ||
           props.filters.storage;
});

const otherLaptops = computed(() => {
    if (!hasFilters.value) return [];
    const topIds = props.topRecommendations.map(l => l.id);
    return props.laptops.filter(l => !topIds.includes(l.id));
});

const displayedLaptops = computed(() => {
    return hasFilters.value ? otherLaptops.value : props.laptops;
});

// Méthodes
const formatPrice = (price) => {
    return new Intl.NumberFormat('fr-FR', {
        style: 'currency',
        currency: 'EUR',
        minimumFractionDigits: 0,
    }).format(price);
};

const isInComparison = (laptopId) => {
    return comparisonList.value.some(l => l.id === laptopId);
};

const toggleComparison = (laptop) => {
    const index = comparisonList.value.findIndex(l => l.id === laptop.id);
    
    if (index > -1) {
        comparisonList.value.splice(index, 1);
    } else if (comparisonList.value.length < 2) {
        comparisonList.value.push(laptop);
    }
    
    // Sauvegarder dans localStorage
    localStorage.setItem('comparisonList', JSON.stringify(comparisonList.value));
};

const openComparison = () => {
    if (comparisonList.value.length === 2) {
        showComparison.value = true;
    }
};

const clearComparison = () => {
    comparisonList.value = [];
    localStorage.removeItem('comparisonList');
};

const updateFilters = (newFilters) => {
    router.get('/novice', newFilters, {
        preserveState: true,
        preserveScroll: true,
    });
};
</script>