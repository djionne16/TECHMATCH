<template>
    <Teleport to="body">
        <Transition
            enter-active-class="transition ease-out duration-300"
            enter-from-class="opacity-0"
            enter-to-class="opacity-100"
            leave-active-class="transition ease-in duration-200"
            leave-from-class="opacity-100"
            leave-to-class="opacity-0"
        >
            <div 
                v-if="isOpen"
                class="fixed inset-0 z-50 flex items-center justify-center p-4"
                @click.self="$emit('close')"
            >
                <!-- Backdrop -->
                <div class="absolute inset-0 bg-black/80 backdrop-blur-sm"></div>

                <!-- Modal -->
                <div class="relative w-full max-w-4xl bg-tech-dark rounded-2xl border border-tech-border shadow-2xl">
                    
                    <!-- Header -->
                    <div class="flex items-center justify-between px-6 py-4 border-b border-tech-border">
                        <h2 class="text-xl font-bold text-white">Comparaison des modèles</h2>
                        <button 
                            @click="$emit('close')"
                            class="text-gray-400 hover:text-white transition-colors"
                        >
                            <XMarkIcon class="w-6 h-6" />
                        </button>
                    </div>

                    <!-- Contenu -->
                    <div class="p-6">
                        
                        <!-- En-têtes : Images et noms des laptops -->
                        <div class="grid grid-cols-3 gap-4 mb-6">
                            <!-- Colonne vide pour les labels -->
                            <div></div>
                            <!-- Laptop 1 -->
                            <div class="text-center">
                                <div class="bg-tech-card rounded-xl overflow-hidden mb-3 mx-auto" style="max-width: 200px;">
                                    <img 
                                        :src="laptop1.image_url || 'https://images.unsplash.com/photo-1496181133206-80ce9b88a853?w=300'" 
                                        :alt="laptop1.name"
                                        class="w-full h-28 object-cover"
                                    />
                                </div>
                                <h3 class="font-bold text-white text-sm">{{ laptop1.name }}</h3>
                                <span 
                                    v-if="getWinner() === 1"
                                    class="inline-flex items-center gap-1 mt-2 px-3 py-1 bg-green-500 text-white text-xs font-medium rounded-full"
                                >
                                    ⭐ Recommandé
                                </span>
                            </div>
                            <!-- Laptop 2 -->
                            <div class="text-center">
                                <div class="bg-tech-card rounded-xl overflow-hidden mb-3 mx-auto" style="max-width: 200px;">
                                    <img 
                                        :src="laptop2.image_url || 'https://images.unsplash.com/photo-1496181133206-80ce9b88a853?w=300'" 
                                        :alt="laptop2.name"
                                        class="w-full h-28 object-cover"
                                    />
                                </div>
                                <h3 class="font-bold text-white text-sm">{{ laptop2.name }}</h3>
                                <span 
                                    v-if="getWinner() === 2"
                                    class="inline-flex items-center gap-1 mt-2 px-3 py-1 bg-green-500 text-white text-xs font-medium rounded-full"
                                >
                                    ⭐ Recommandé
                                </span>
                            </div>
                        </div>

                        <!-- Lignes de comparaison -->
                        <div class="space-y-2">
                            
                            <!-- Prix -->
                            <div class="grid grid-cols-3 gap-4 items-center">
                                <div class="flex items-center gap-2 text-gray-400 text-sm">
                                    <span>€</span> Prix
                                </div>
                                <div :class="['rounded-lg p-2 text-center', laptop1.price <= laptop2.price ? 'bg-novice-primary/20' : '']">
                                    <span :class="['font-bold', laptop1.price <= laptop2.price ? 'text-novice-primary' : 'text-white']">
                                        {{ formatPrice(laptop1.price) }}
                                    </span>
                                </div>
                                <div :class="['rounded-lg p-2 text-center', laptop2.price < laptop1.price ? 'bg-novice-primary/20' : '']">
                                    <span :class="['font-bold', laptop2.price < laptop1.price ? 'text-novice-primary' : 'text-white']">
                                        {{ formatPrice(laptop2.price) }}
                                    </span>
                                </div>
                            </div>

                            <!-- Poids -->
                            <div class="grid grid-cols-3 gap-4 items-center">
                                <div class="flex items-center gap-2 text-gray-400 text-sm">
                                    <ScaleIcon class="w-4 h-4" /> Poids
                                </div>
                                <div :class="['rounded-lg p-2 text-center', laptop1.weight <= laptop2.weight ? 'bg-novice-primary/20' : '']">
                                    <span :class="['font-bold', laptop1.weight <= laptop2.weight ? 'text-novice-primary' : 'text-white']">
                                        {{ laptop1.weight }} kg
                                    </span>
                                    <span v-if="laptop1.weight <= 1.3" class="ml-2 px-2 py-0.5 bg-green-500/20 text-green-400 text-xs rounded">🪶 Plume</span>
                                </div>
                                <div :class="['rounded-lg p-2 text-center', laptop2.weight < laptop1.weight ? 'bg-novice-primary/20' : '']">
                                    <span :class="['font-bold', laptop2.weight < laptop1.weight ? 'text-novice-primary' : 'text-white']">
                                        {{ laptop2.weight }} kg
                                    </span>
                                    <span v-if="laptop2.weight <= 1.3" class="ml-2 px-2 py-0.5 bg-green-500/20 text-green-400 text-xs rounded">🪶 Plume</span>
                                </div>
                            </div>

                            <!-- Autonomie -->
                            <div class="grid grid-cols-3 gap-4 items-center">
                                <div class="flex items-center gap-2 text-gray-400 text-sm">
                                    <BoltIcon class="w-4 h-4" /> Autonomie
                                </div>
                                <div :class="['rounded-lg p-2', laptop1.battery_life >= laptop2.battery_life ? 'bg-novice-primary/20' : '']">
                                    <span :class="['font-bold', laptop1.battery_life >= laptop2.battery_life ? 'text-novice-primary' : 'text-white']">
                                        {{ laptop1.battery_life }}h
                                    </span>
                                    <div class="mt-1 h-1.5 bg-tech-darker rounded-full overflow-hidden">
                                        <div class="h-full bg-novice-primary rounded-full" :style="{ width: (laptop1.battery_life / 20 * 100) + '%' }"></div>
                                    </div>
                                </div>
                                <div :class="['rounded-lg p-2', laptop2.battery_life > laptop1.battery_life ? 'bg-novice-primary/20' : '']">
                                    <span :class="['font-bold', laptop2.battery_life > laptop1.battery_life ? 'text-novice-primary' : 'text-white']">
                                        {{ laptop2.battery_life }}h
                                    </span>
                                    <div class="mt-1 h-1.5 bg-tech-darker rounded-full overflow-hidden">
                                        <div class="h-full bg-purple-500 rounded-full" :style="{ width: (laptop2.battery_life / 20 * 100) + '%' }"></div>
                                    </div>
                                </div>
                            </div>

                            <!-- Écran -->
                            <div class="grid grid-cols-3 gap-4 items-center">
                                <div class="flex items-center gap-2 text-gray-400 text-sm">
                                    <ComputerDesktopIcon class="w-4 h-4" /> Écran
                                </div>
                                <div class="p-2 text-center">
                                    <span class="font-bold text-white">{{ laptop1.screen_size }} pouces</span>
                                    <p class="text-xs text-gray-500">{{ getScreenDesc(laptop1.screen_size) }}</p>
                                </div>
                                <div class="p-2 text-center">
                                    <span class="font-bold text-white">{{ laptop2.screen_size }} pouces</span>
                                    <p class="text-xs text-gray-500">{{ getScreenDesc(laptop2.screen_size) }}</p>
                                </div>
                            </div>

                            <!-- Processeur -->
                            <div class="grid grid-cols-3 gap-4 items-center">
                                <div class="flex items-center gap-2 text-gray-400 text-sm">
                                    <CpuChipIcon class="w-4 h-4" /> Processeur
                                </div>
                                <div :class="['rounded-lg p-2', getProcScore(1) >= getProcScore(2) ? 'bg-novice-primary/20' : '']">
                                    <span :class="['font-bold text-sm', getProcScore(1) >= getProcScore(2) ? 'text-novice-primary' : 'text-white']">
                                        {{ laptop1.processor?.name || 'N/A' }}
                                    </span>
                                    <p class="text-xs text-gray-500">Score: {{ getProcScore(1) }}/100</p>
                                </div>
                                <div :class="['rounded-lg p-2', getProcScore(2) > getProcScore(1) ? 'bg-novice-primary/20' : '']">
                                    <span :class="['font-bold text-sm', getProcScore(2) > getProcScore(1) ? 'text-novice-primary' : 'text-white']">
                                        {{ laptop2.processor?.name || 'N/A' }}
                                    </span>
                                    <p class="text-xs text-gray-500">Score: {{ getProcScore(2) }}/100</p>
                                </div>
                            </div>

                            <!-- Carte graphique -->
                            <div class="grid grid-cols-3 gap-4 items-center">
                                <div class="flex items-center gap-2 text-gray-400 text-sm">
                                    CARTE GRAPHIQUE
                                </div>
                                <div class="p-2">
                                    <span class="font-bold text-white text-sm">{{ laptop1.graphics_card?.name || 'Intégrée' }}</span>
                                </div>
                                <div class="p-2">
                                    <span class="font-bold text-white text-sm">{{ laptop2.graphics_card?.name || 'Intégrée' }}</span>
                                </div>
                            </div>

                            <!-- RAM -->
                            <div class="grid grid-cols-3 gap-4 items-center">
                                <div class="flex items-center gap-2 text-gray-400 text-sm">
                                    RAM
                                </div>
                                <div class="p-2">
                                    <span class="font-bold text-white">{{ laptop1.ram_size }} Go </span>
                                </div>
                                <div class="p-2">
                                    <span class="font-bold text-white">{{ laptop2.ram_size }} Go </span>
                                </div>
                            </div>

                            <!-- Stockage -->
                            <div class="grid grid-cols-3 gap-4 items-center">
                                <div class="flex items-center gap-2 text-gray-400 text-sm">
                                    Stockage
                                </div>
                                <div class="p-2">
                                    <span class="font-bold text-white">{{ laptop1.storage_size }} Go</span>
                                </div>
                                <div class="p-2">
                                    <span class="font-bold text-white">{{ laptop2.storage_size }} Go</span>
                                </div>
                            </div>

                        </div>

                        <!-- Conclusions -->
                        <div class="grid grid-cols-3 gap-4 mt-6">
                            <div></div>
                            <div class="border border-novice-primary/30 rounded-xl p-3 text-center">
                                <p class="text-novice-primary font-medium text-sm">{{ getConclusion(1) }}</p>
                                <p class="text-novice-primary/60 text-xs">{{ getSubConclusion(1) }}</p>
                            </div>
                            <div class="border border-novice-primary/30 rounded-xl p-3 text-center">
                                <p class="text-novice-primary font-medium text-sm">{{ getConclusion(2) }}</p>
                                <p class="text-novice-primary/60 text-xs">{{ getSubConclusion(2) }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Footer -->
                    <div class="px-6 py-4 border-t border-tech-border flex justify-center">
                        <button @click="$emit('close')" class="btn btn-novice">
                            ← Revenir à la page
                        </button>
                    </div>
                </div>
            </div>
        </Transition>
    </Teleport>
</template>

<script setup>
import { XMarkIcon, ScaleIcon, BoltIcon, ComputerDesktopIcon, CpuChipIcon } from '@heroicons/vue/24/outline';

const props = defineProps({
    isOpen: Boolean,
    laptop1: Object,
    laptop2: Object,
});

defineEmits(['close']);

const formatPrice = (price) => {
    return new Intl.NumberFormat('fr-FR', {
        style: 'currency',
        currency: 'EUR',
        minimumFractionDigits: 0,
    }).format(price);
};

const getScreenDesc = (size) => {
    if (size <= 13.5) return 'Compact (Facile à transporter)';
    if (size <= 15) return 'Confortable';
    return 'Grand écran';
};

const getProcScore = (num) => {
    const laptop = num === 1 ? props.laptop1 : props.laptop2;
    return laptop.processor?.performance_score || 0;
};

const getWinner = () => {
    let score1 = 0, score2 = 0;
    
    if (props.laptop1.price <= props.laptop2.price) score1++; else score2++;
    if (props.laptop1.weight <= props.laptop2.weight) score1++; else score2++;
    if (props.laptop1.battery_life >= props.laptop2.battery_life) score1++; else score2++;
    if (getProcScore(1) >= getProcScore(2)) score1++; else score2++;
    if (props.laptop1.ram_size >= props.laptop2.ram_size) score1++; else score2++;
    if (props.laptop1.storage_size >= props.laptop2.storage_size) score1++; else score2++;
    
    if (score1 > score2) return 1;
    if (score2 > score1) return 2;
    return 0;
};

const getConclusion = (num) => {
    const laptop = num === 1 ? props.laptop1 : props.laptop2;
    const other = num === 1 ? props.laptop2 : props.laptop1;
    
    if (laptop.battery_life > other.battery_life && laptop.weight < other.weight) {
        return 'Meilleure autonomie de sa catégorie';
    }
    if (laptop.price < other.price) return 'Le choix malin';
    if (getProcScore(num) > getProcScore(num === 1 ? 2 : 1)) return 'Plus performant';
    return 'Bon rapport qualité/prix';
};

const getSubConclusion = (num) => {
    const laptop = num === 1 ? props.laptop1 : props.laptop2;
    const other = num === 1 ? props.laptop2 : props.laptop1;
    
    if (laptop.weight < other.weight) return 'Idéal pour bouger';
    if (laptop.price < other.price) return 'Économique';
    return '';
};
</script>