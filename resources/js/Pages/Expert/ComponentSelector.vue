<template>
    <div class="bg-tech-card rounded-xl border border-tech-border overflow-hidden">
        <!-- En-tête de la carte -->
        <button
            @click="toggleOpen"
            class="w-full p-4 flex items-center justify-between hover:bg-tech-darker transition-colors"
        >
            <div class="flex items-center gap-3">
                <!-- Icône -->
                <div 
                    :class="[
                        'w-10 h-10 rounded-lg flex items-center justify-center',
                        selected ? 'bg-expert-primary/20' : 'bg-tech-darker'
                    ]"
                >
                    <component 
                        :is="icon" 
                        :class="[
                            'w-5 h-5',
                            selected ? 'text-expert-primary' : 'text-gray-400'
                        ]"
                    />
                </div>
                
                <!-- Titre et sélection -->
                <div class="text-left">
                    <p class="text-sm text-gray-400">{{ title }}</p>
                    <p 
                        :class="[
                            'font-medium',
                            selected ? 'text-white' : 'text-gray-500'
                        ]"
                    >
                        {{ selected ? selected.name : 'Non défini' }}
                    </p>
                </div>
            </div>

            <!-- Chevron ou bouton clear -->
            <div class="flex items-center gap-2">
                <button
                    v-if="selected"
                    @click.stop="$emit('clear')"
                    class="p-1 text-gray-400 hover:text-white transition-colors"
                >
                    <XMarkIcon class="w-5 h-5" />
                </button>
                <ChevronDownIcon 
                    :class="[
                        'w-5 h-5 text-gray-400 transition-transform',
                        isOpen ? 'rotate-180' : ''
                    ]"
                />
            </div>
        </button>

        <!-- Liste déroulante des options -->
        <Transition
            enter-active-class="transition ease-out duration-200"
            enter-from-class="opacity-0 -translate-y-2"
            enter-to-class="opacity-100 translate-y-0"
            leave-active-class="transition ease-in duration-150"
            leave-from-class="opacity-100 translate-y-0"
            leave-to-class="opacity-0 -translate-y-2"
        >
            <div v-if="isOpen" class="border-t border-tech-border">
                <!-- Barre de recherche -->
                <div class="p-3 border-b border-tech-border">
                    <div class="relative">
                        <MagnifyingGlassIcon class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" />
                        <input
                            v-model="searchQuery"
                            type="text"
                            :placeholder="'Rechercher un ' + title.toLowerCase() + '...'"
                            class="w-full pl-9 pr-3 py-2 bg-tech-darker border border-tech-border rounded-lg 
                                   text-white text-sm placeholder-gray-500 
                                   focus:border-expert-primary focus:outline-none"
                        />
                    </div>
                </div>

                <!-- Liste des options -->
                <div class="max-h-64 overflow-y-auto">
                    <button
                        v-for="option in filteredOptions"
                        :key="option.id"
                        @click="selectOption(option)"
                        :class="[
                            'w-full p-3 flex items-center justify-between text-left transition-colors',
                            selected?.id === option.id 
                                ? 'bg-expert-primary/20 text-expert-primary' 
                                : 'text-white hover:bg-tech-darker'
                        ]"
                    >
                        <div>
                            <p class="font-medium">{{ option.name }}</p>
                            <p v-if="option.description" class="text-xs text-gray-500">
                                {{ option.description }}
                            </p>
                        </div>
                        
                        <!-- Score de performance si disponible -->
                        <span 
                            v-if="option.performance_score"
                            class="text-sm text-expert-primary font-medium"
                        >
                            {{ option.performance_score }}/100
                        </span>
                    </button>

                    <!-- Aucun résultat -->
                    <div 
                        v-if="filteredOptions.length === 0"
                        class="p-4 text-center text-gray-500"
                    >
                        Aucun résultat trouvé
                    </div>
                </div>
            </div>
        </Transition>
    </div>
</template>

<script setup>
/**
 * COMPONENT SELECTOR
 * 
 * Ce composant affiche une carte déroulante permettant de sélectionner
 * un composant (CPU, GPU, RAM, etc.) parmi une liste d'options.
 * 
 * Props :
 * - title : Titre affiché (ex: "Processeur (CPU)")
 * - icon : Icône à afficher
 * - selected : L'option actuellement sélectionnée
 * - options : Liste des options disponibles
 * 
 * Events :
 * - select : Émis quand une option est sélectionnée
 * - clear : Émis quand on efface la sélection
 */

import { ref, computed } from 'vue';
import { 
    ChevronDownIcon, 
    XMarkIcon,
    MagnifyingGlassIcon 
} from '@heroicons/vue/24/outline';

// ============================================
// PROPS
// ============================================
const props = defineProps({
    title: {
        type: String,
        required: true
    },
    icon: {
        type: Object,
        required: true
    },
    selected: {
        type: Object,
        default: null
    },
    options: {
        type: Array,
        default: () => []
    },
    color: {
        type: String,
        default: 'expert'
    }
});

// ============================================
// EVENTS
// ============================================
const emit = defineEmits(['select', 'clear']);

// ============================================
// ÉTAT LOCAL
// ============================================

// Est-ce que la liste est ouverte ?
const isOpen = ref(false);

// Texte de recherche
const searchQuery = ref('');

// ============================================
// COMPUTED
// ============================================

// Options filtrées par la recherche
const filteredOptions = computed(() => {
    if (!searchQuery.value) {
        return props.options;
    }
    
    const query = searchQuery.value.toLowerCase();
    return props.options.filter(option => 
        option.name.toLowerCase().includes(query)
    );
});

// ============================================
// MÉTHODES
// ============================================

// Ouvre/Ferme la liste
const toggleOpen = () => {
    isOpen.value = !isOpen.value;
    if (!isOpen.value) {
        searchQuery.value = ''; // Reset la recherche quand on ferme
    }
};

// Sélectionne une option
const selectOption = (option) => {
    emit('select', option);
    isOpen.value = false;
    searchQuery.value = '';
};
</script>