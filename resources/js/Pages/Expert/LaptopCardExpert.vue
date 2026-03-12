<template>
    <div class="bg-tech-card rounded-xl border border-tech-border overflow-hidden hover:border-expert-primary/50 transition-all">
        <!-- Image -->
        <a :href="'/expert/laptop/' + laptop.id" class="block relative h-32 bg-tech-darker">
            <img 
                :src="laptop.image_url || 'https://images.unsplash.com/photo-1496181133206-80ce9b88a853?w=400'" 
                :alt="laptop.name"
                class="w-full h-full object-cover hover:scale-105 transition-transform"
            />
            <!-- Badge de correspondance -->
            <div 
                v-if="matchScore > 0"
                class="absolute top-2 right-2 px-2 py-1 bg-expert-primary text-white text-xs font-bold rounded-full"
            >
                {{ matchScore }}% match
            </div>
        </a>

        <!-- Contenu -->
        <div class="p-4">
            <!-- Nom et prix -->
            <a :href="'/expert/laptop/' + laptop.id" class="block">
                <h3 class="text-sm font-bold text-white mb-1 line-clamp-1 hover:text-expert-primary transition-colors">
                    {{ laptop.name }}
                </h3>
            </a>
            <p class="text-lg font-bold text-expert-primary mb-3">{{ formatPrice(laptop.price) }}</p>

            <!-- Composants correspondants -->
            <div class="space-y-2">
                <!-- Processeur -->
                <div 
                    :class="[
                        'flex items-center gap-2 text-xs p-2 rounded-lg',
                        isProcessorMatch ? 'bg-expert-primary/20 text-expert-primary' : 'bg-tech-darker text-gray-400'
                    ]"
                >
                    <CpuChipIcon class="w-4 h-4 flex-shrink-0" />
                    <span class="truncate">{{ laptop.processor?.name || 'N/A' }}</span>
                    <CheckIcon v-if="isProcessorMatch" class="w-4 h-4 ml-auto flex-shrink-0" />
                </div>

                <!-- Carte graphique -->
                <div 
                    :class="[
                        'flex items-center gap-2 text-xs p-2 rounded-lg',
                        isGraphicsMatch ? 'bg-expert-primary/20 text-expert-primary' : 'bg-tech-darker text-gray-400'
                    ]"
                >
                    <SparklesIcon class="w-4 h-4 flex-shrink-0" />
                    <span class="truncate">{{ laptop.graphics_card?.name || 'Intégrée' }}</span>
                    <CheckIcon v-if="isGraphicsMatch" class="w-4 h-4 ml-auto flex-shrink-0" />
                </div>

                <!-- RAM -->
                <div 
                    :class="[
                        'flex items-center gap-2 text-xs p-2 rounded-lg',
                        isRamMatch ? 'bg-expert-primary/20 text-expert-primary' : 'bg-tech-darker text-gray-400'
                    ]"
                >
                    <CircleStackIcon class="w-4 h-4 flex-shrink-0" />
                    <span>{{ laptop.ram_size }} Go {{ laptop.ram_type }}</span>
                    <CheckIcon v-if="isRamMatch" class="w-4 h-4 ml-auto flex-shrink-0" />
                </div>

                <!-- Stockage -->
                <div 
                    :class="[
                        'flex items-center gap-2 text-xs p-2 rounded-lg',
                        isStorageMatch ? 'bg-expert-primary/20 text-expert-primary' : 'bg-tech-darker text-gray-400'
                    ]"
                >
                    <FolderIcon class="w-4 h-4 flex-shrink-0" />
                    <span>{{ laptop.storage_size }} Go {{ laptop.storage_type }}</span>
                    <CheckIcon v-if="isStorageMatch" class="w-4 h-4 ml-auto flex-shrink-0" />
                </div>
            </div>

            <!-- Bouton voir détails -->
            <a 
                :href="'/expert/laptop/' + laptop.id"
                class="mt-4 w-full py-2 bg-expert-primary/20 text-expert-primary text-sm font-medium rounded-lg 
                       hover:bg-expert-primary hover:text-white transition-all flex items-center justify-center gap-2"
            >
                <EyeIcon class="w-4 h-4" />
                Voir les détails
            </a>
        </div>
    </div>
</template>

<script setup>
/**
 * LAPTOP CARD EXPERT
 * 
 * Affiche une carte de laptop avec mise en évidence des composants
 * qui correspondent aux critères sélectionnés par l'utilisateur.
 * 
 * Props :
 * - laptop : Les données du laptop
 * - selectedComponents : Les composants choisis par l'utilisateur
 */

import { computed } from 'vue';
import { 
    CpuChipIcon, 
    SparklesIcon, 
    CircleStackIcon, 
    FolderIcon,
    CheckIcon,
    EyeIcon
} from '@heroicons/vue/24/outline';

const props = defineProps({
    laptop: {
        type: Object,
        required: true
    },
    selectedComponents: {
        type: Object,
        default: () => ({})
    }
});

// ============================================
// FORMATAGE
// ============================================

const formatPrice = (price) => {
    return new Intl.NumberFormat('fr-FR', {
        style: 'currency',
        currency: 'EUR',
        minimumFractionDigits: 0,
    }).format(price);
};

// ============================================
// VÉRIFICATION DES CORRESPONDANCES
// ============================================

/**
 * Vérifie si le processeur du laptop correspond au critère
 */
const isProcessorMatch = computed(() => {
    if (!props.selectedComponents.processor) return false;
    return props.laptop.processor?.id === props.selectedComponents.processor.id;
});

/**
 * Vérifie si la carte graphique correspond au critère
 */
const isGraphicsMatch = computed(() => {
    if (!props.selectedComponents.graphics) return false;
    return props.laptop.graphics_card?.id === props.selectedComponents.graphics.id;
});

/**
 * Vérifie si la RAM correspond au critère
 */
const isRamMatch = computed(() => {
    if (!props.selectedComponents.ram) return false;
    return props.laptop.ram_size >= props.selectedComponents.ram.value;
});

/**
 * Vérifie si le stockage correspond au critère
 */
const isStorageMatch = computed(() => {
    if (!props.selectedComponents.storage) return false;
    return props.laptop.storage_size >= props.selectedComponents.storage.value;
});

/**
 * Calcule le score de correspondance (%)
 * Compte combien de critères sélectionnés correspondent
 */
const matchScore = computed(() => {
    let matches = 0;
    let total = 0;

    if (props.selectedComponents.processor) {
        total++;
        if (isProcessorMatch.value) matches++;
    }
    if (props.selectedComponents.graphics) {
        total++;
        if (isGraphicsMatch.value) matches++;
    }
    if (props.selectedComponents.ram) {
        total++;
        if (isRamMatch.value) matches++;
    }
    if (props.selectedComponents.storage) {
        total++;
        if (isStorageMatch.value) matches++;
    }

    if (total === 0) return 0;
    return Math.round((matches / total) * 100);
});
</script>