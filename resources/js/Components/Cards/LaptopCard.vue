<template>
    <div class="bg-tech-card rounded-xl overflow-hidden border border-tech-border hover:border-novice-primary/50 transition-all flex flex-col h-full">
        <!-- Image -->
        <a :href="'/novice/laptop/' + laptop.id" class="block relative h-36 bg-tech-darker flex-shrink-0">
            <img 
                :src="laptop.image_url || 'https://images.unsplash.com/photo-1496181133206-80ce9b88a853?w=400'" 
                :alt="laptop.name"
                class="w-full h-full object-cover"
            />
            <div v-if="isBest" class="absolute top-2 left-2 px-2 py-1 bg-yellow-500 text-yellow-900 text-xs font-bold rounded-full">
                ⭐ Meilleur choix
            </div>
        </a>

        <!-- Contenu -->
        <div class="p-4 flex flex-col flex-1">
            <!-- Nom -->
            <a :href="'/novice/laptop/' + laptop.id" class="block">
                <h3 class="text-base font-bold text-white mb-1 line-clamp-1 hover:text-novice-primary transition-colors">{{ laptop.name }}</h3>
            </a>
            
            <!-- Prix -->
            <p class="text-xl font-bold text-novice-primary mb-3">{{ formatPrice(laptop.price) }}</p>

            <!-- Badges rapides -->
            <div class="flex flex-wrap gap-1.5 mb-3">
                <span class="px-2 py-1 bg-tech-darker rounded-lg text-xs text-white flex items-center gap-1">
                    <ScaleIcon class="w-3 h-3 text-novice-primary" /> {{ laptop.weight }} kg
                </span>
                <span class="px-2 py-1 bg-tech-darker rounded-lg text-xs text-white flex items-center gap-1">
                    <ClockIcon class="w-3 h-3 text-novice-primary" /> {{ laptop.battery_life }}h
                </span>
                <span class="px-2 py-1 bg-tech-darker rounded-lg text-xs text-white">
                    {{ laptop.screen_size }}" {{ laptop.screen_type }}
                </span>
            </div>

            <!-- Specs détaillées -->
            <div class="bg-tech-darker rounded-lg p-3 mb-3 space-y-2 text-sm flex-1">
                <!-- Processeur -->
                <div class="flex items-start gap-2">
                    <CpuChipIcon class="w-4 h-4 text-novice-primary flex-shrink-0 mt-0.5" />
                    <div class="min-w-0">
                        <span class="text-gray-300">Processeur : </span>
                        <span class="text-white font-medium">{{ laptop.processor?.name || 'N/A' }}</span>
                        <p class="text-gray-400 text-xs">{{ getProcessorDescription() }}</p>
                    </div>
                </div>
                <!-- Mémoire -->
                <div class="flex items-center gap-2">
                    <CircleStackIcon class="w-4 h-4 text-novice-primary flex-shrink-0" />
                    <span class="text-gray-300">Mémoire : </span>
                    <span class="text-white font-medium">{{ laptop.ram_size }} Go {{ laptop.ram_type }}</span>
                </div>
                <!-- Stockage -->
                <div class="flex items-start gap-2">
                    <FolderIcon class="w-4 h-4 text-novice-primary flex-shrink-0 mt-0.5" />
                    <div class="min-w-0">
                        <span class="text-gray-300">Stockage : </span>
                        <span class="text-white font-medium">{{ laptop.storage_size }} Go {{ laptop.storage_type }}</span>
                        <p class="text-gray-400 text-xs">{{ getStorageDescription() }}</p>
                    </div>
                </div>
            </div>

            <!-- Barres de performance -->
            <div class="space-y-2 mb-3">
                <!-- Performance -->
                <div>
                    <div class="flex justify-between text-sm mb-1">
                        <span class="text-white flex items-center gap-1">
                            <BoltIcon class="w-4 h-4 text-yellow-400" /> Performance
                        </span>
                        <span class="text-white font-bold">{{ laptop.performance_score }}/100</span>
                    </div>
                    <div class="h-2 bg-tech-darker rounded-full overflow-hidden">
                        <div 
                            class="h-full bg-gradient-to-r from-novice-primary to-blue-400 rounded-full"
                            :style="{ width: laptop.performance_score + '%' }"
                        ></div>
                    </div>
                </div>
                <!-- Autonomie -->
                <div>
                    <div class="flex justify-between text-sm mb-1">
                        <span class="text-white flex items-center gap-1">
                            <ClockIcon class="w-4 h-4 text-green-400" /> Autonomie
                        </span>
                        <span class="text-white font-bold">{{ laptop.battery_life }}h</span>
                    </div>
                    <div class="h-2 bg-tech-darker rounded-full overflow-hidden">
                        <div 
                            class="h-full bg-gradient-to-r from-green-500 to-emerald-400 rounded-full"
                            :style="{ width: (laptop.battery_life / 20 * 100) + '%' }"
                        ></div>
                    </div>
                </div>
            </div>

            <!-- Bouton Comparer -->
            <button 
                @click="$emit('toggle-comparison', laptop)"
                :class="[
                    'w-full py-2.5 rounded-lg font-medium transition-all flex items-center justify-center gap-2 text-sm mt-auto',
                    isInComparison 
                        ? 'bg-novice-primary text-white' 
                        : 'bg-novice-primary/20 text-novice-primary hover:bg-novice-primary hover:text-white'
                ]"
            >
                <ArrowsRightLeftIcon class="w-4 h-4" />
                {{ isInComparison ? 'Sélectionné' : 'Comparer' }}
            </button>
        </div>
    </div>
</template>

<script setup>
import { 
    ScaleIcon, 
    BoltIcon, 
    ClockIcon,
    CpuChipIcon,
    CircleStackIcon,
    FolderIcon,
    ArrowsRightLeftIcon
} from '@heroicons/vue/24/outline';

const props = defineProps({
    laptop: Object,
    isBest: Boolean,
    isInComparison: Boolean,
});

defineEmits(['toggle-comparison']);

const formatPrice = (price) => {
    return new Intl.NumberFormat('fr-FR', {
        style: 'currency',
        currency: 'EUR',
        minimumFractionDigits: 0,
        maximumFractionDigits: 0,
    }).format(price);
};

const getProcessorDescription = () => {
    const score = props.laptop.performance_score || 50;
    if (score >= 90) return 'Cerveau absolu, le plus puissant';
    if (score >= 75) return 'Cerveau de génie professionnel';
    if (score >= 60) return 'Cerveau de monstre pour gamers';
    if (score >= 40) return 'Bon processeur polyvalent';
    return 'Processeur efficace';
};

const getStorageDescription = () => {
    const size = props.laptop.storage_size;
    const photos = Math.round(size * 400);
    return `Espace pour ${photos.toLocaleString('fr-FR')} photos`;
};
</script>