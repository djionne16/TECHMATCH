<template>
    <Teleport to="body">
        <div class="fixed inset-0 z-50 flex justify-end">
            <!-- Overlay -->
            <div 
                class="absolute inset-0 bg-black/60 backdrop-blur-sm"
                @click="$emit('close')"
            ></div>

            <!-- Sidebar Modal -->
            <div class="relative w-full max-w-lg bg-tech-dark border-l border-tech-border h-full overflow-hidden flex flex-col animate-slide-in">
                <!-- Header -->
                <div class="p-6 border-b border-tech-border">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-xl font-bold text-white">{{ getTitle }}</h2>
                        <button 
                            @click="$emit('close')"
                            class="p-2 text-gray-400 hover:text-white hover:bg-tech-card rounded-lg transition-colors"
                        >
                            <XMarkIcon class="w-5 h-5" />
                        </button>
                    </div>

                    <!-- Barre de recherche -->
                    <div class="relative">
                        <MagnifyingGlassIcon class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400" />
                        <input
                            v-model="searchQuery"
                            type="text"
                            placeholder="Rechercher (ex: RTX 4090, AM5, 850W)..."
                            class="w-full pl-12 pr-4 py-3 bg-tech-card border border-tech-border rounded-xl text-white placeholder-gray-500 focus:outline-none focus:border-expert-primary transition-colors"
                        />
                    </div>

                    <!-- Options de tri -->
                    <div class="flex gap-2 mt-4">
                        <button
                            v-for="sort in sortOptions"
                            :key="sort.id"
                            @click="currentSort = sort.id"
                            :class="[
                                'px-3 py-1.5 text-xs rounded-lg transition-colors',
                                currentSort === sort.id
                                    ? 'bg-expert-primary text-white'
                                    : 'bg-tech-card text-gray-400 hover:text-white'
                            ]"
                        >
                            {{ sort.label }}
                        </button>
                    </div>
                </div>

                <!-- Liste des composants -->
                <div class="flex-1 overflow-y-auto p-4 space-y-3">
                    <div v-if="sortedComponents.length === 0" class="text-center py-10">
                        <CubeIcon class="w-12 h-12 text-gray-600 mx-auto mb-3" />
                        <p class="text-gray-400">Aucun composant trouvé</p>
                    </div>

                    <div
                        v-for="(component, index) in sortedComponents"
                        :key="component.id"
                        @click="selectComponent(component)"
                        :class="[
                            'component-card',
                            selectedId === component.id && 'selected',
                            getBestBadge(component, index) === 'best-performance' && 'best-performance',
                            getBestBadge(component, index) === 'best-value' && 'best-value'
                        ]"
                    >
                        <!-- Badges spéciaux -->
                        <div v-if="getBestBadge(component, index)" class="special-badge-container">
                            <span :class="['special-badge', getBestBadge(component, index)]">
                                <TrophyIcon v-if="getBestBadge(component, index) === 'best-performance'" class="w-3 h-3" />
                                <SparklesIcon v-if="getBestBadge(component, index) === 'best-value'" class="w-3 h-3" />
                                {{ getBadgeLabel(getBestBadge(component, index)) }}
                            </span>
                        </div>

                        <!-- Image -->
                        <div class="component-image">
                            <img 
                                v-if="component.image_url" 
                                :src="component.image_url" 
                                :alt="component.name"
                                class="w-full h-full object-contain"
                            />
                            <div v-else class="placeholder">
                                <component :is="getTypeIcon()" class="w-10 h-10 text-gray-600" />
                            </div>
                        </div>

                        <!-- Infos -->
                        <div class="component-info">
                            <h3 class="component-name">{{ component.name }}</h3>
                            <p class="component-brand">{{ component.brand }}</p>
                            <p class="component-price">{{ formatPrice(component.price) }}</p>

                            <!-- Barre de performance -->
                            <div class="performance-bar">
                                <div class="performance-label">
                                    <span>Performance</span>
                                    <span class="performance-value">{{ getPerformanceScore(component) }}/100</span>
                                </div>
                                <div class="bar-bg">
                                    <div 
                                        class="bar-fill"
                                        :style="{ width: getPerformanceScore(component) + '%' }"
                                        :class="getPerformanceColor(getPerformanceScore(component))"
                                    ></div>
                                </div>
                            </div>

                            <!-- Spécifications clés -->
                            <div class="specs-grid">
                                <!-- Processeur -->
                                <template v-if="component.type === 'processor'">
                                    <div class="spec-item">
                                        <span class="spec-label">Cœurs</span>
                                        <span class="spec-value">{{ component.cores }}C/{{ component.threads }}T</span>
                                    </div>
                                    <div class="spec-item">
                                        <span class="spec-label">Boost</span>
                                        <span class="spec-value">{{ component.boost_clock }} GHz</span>
                                    </div>
                                    <div class="spec-item">
                                        <span class="spec-label">Cache</span>
                                        <span class="spec-value">{{ component.specs?.cache_l3 }}</span>
                                    </div>
                                    <div class="spec-item">
                                        <span class="spec-label">TDP</span>
                                        <span class="spec-value">{{ component.tdp }}W</span>
                                    </div>
                                </template>

                                <!-- Carte mère -->
                                <template v-if="component.type === 'motherboard'">
                                    <div class="spec-item highlight">
                                        <span class="spec-label">Socket</span>
                                        <span class="spec-value">{{ component.socket }}</span>
                                    </div>
                                    <div class="spec-item">
                                        <span class="spec-label">Chipset</span>
                                        <span class="spec-value">{{ component.chipset }}</span>
                                    </div>
                                    <div class="spec-item">
                                        <span class="spec-label">RAM</span>
                                        <span class="spec-value">{{ component.specs.ram_type }} {{ component.specs.ram_speed }}</span>
                                    </div>
                                    <div class="spec-item">
                                        <span class="spec-label">Format</span>
                                        <span class="spec-value">{{ component.form_factor }}</span>
                                    </div>
                                </template>

                                <!-- Carte graphique -->
                                <template v-if="component.type === 'gpu'">
                                    <div class="spec-item highlight">
                                        <span class="spec-label">VRAM</span>
                                        <span class="spec-value">{{ component.vram }} Go {{ component.vram_type }}</span>
                                    </div>
                                    <div class="spec-item">
                                        <span class="spec-label">Boost</span>
                                        <span class="spec-value">{{ component.specs?.boost_clock }}</span>
                                    </div>
                                    <div class="spec-item">
                                        <span class="spec-label">Bus</span>
                                        <span class="spec-value">{{ component.specs?.memory_bus }}</span>
                                    </div>
                                    <div class="spec-item">
                                        <span class="spec-label">TDP</span>
                                        <span class="spec-value">{{ component.tdp }}W</span>
                                    </div>
                                </template>

                                <!-- RAM -->
                                <template v-if="component.type === 'ram'">
                                    <div class="spec-item">
                                        <span class="spec-label">Capacité</span>
                                        <span class="spec-value">{{ component.specs?.capacity }}</span>
                                    </div>
                                    <div class="spec-item highlight">
                                        <span class="spec-label">Vitesse</span>
                                        <span class="spec-value">{{ component.specs?.speed }}</span>
                                    </div>
                                    <div class="spec-item">
                                        <span class="spec-label">Latence</span>
                                        <span class="spec-value">{{ component.specs?.latency }}</span>
                                    </div>
                                    <div class="spec-item">
                                        <span class="spec-label">RGB</span>
                                        <span class="spec-value">{{ component.specs?.rgb }}</span>
                                    </div>
                                </template>

                                <!-- Stockage -->
                                <template v-if="component.type === 'storage'">
                                    <div class="spec-item">
                                        <span class="spec-label">Capacité</span>
                                        <span class="spec-value">{{ component.specs?.capacity }}</span>
                                    </div>
                                    <div class="spec-item highlight">
                                        <span class="spec-label">Lecture</span>
                                        <span class="spec-value">{{ component.specs?.read_speed }}</span>
                                    </div>
                                    <div class="spec-item">
                                        <span class="spec-label">Écriture</span>
                                        <span class="spec-value">{{ component.specs?.write_speed }}</span>
                                    </div>
                                    <div class="spec-item">
                                        <span class="spec-label">Interface</span>
                                        <span class="spec-value">{{ component.specs?.interface }}</span>
                                    </div>
                                </template>

                                <!-- Alimentation -->
                                <template v-if="component.type === 'psu'">
                                    <div class="spec-item highlight">
                                        <span class="spec-label">Puissance</span>
                                        <span class="spec-value">{{ component.specs?.wattage }}W</span>
                                    </div>
                                    <div class="spec-item">
                                        <span class="spec-label">Certification</span>
                                        <span class="spec-value">{{ component.specs?.certification }}</span>
                                    </div>
                                    <div class="spec-item">
                                        <span class="spec-label">ATX</span>
                                        <span class="spec-value">{{ component.specs?.atx_version }}</span>
                                    </div>
                                    <div class="spec-item">
                                        <span class="spec-label">PCIe 5.0</span>
                                        <span class="spec-value">{{ component.specs?.pcie5_connector }}</span>
                                    </div>
                                </template>

                                <!-- Boîtier -->
                                <template v-if="component.type === 'case'">
                                    <div class="spec-item">
                                        <span class="spec-label">Format</span>
                                        <span class="spec-value">{{ component.specs?.size }}</span>
                                    </div>
                                    <div class="spec-item">
                                        <span class="spec-label">GPU max</span>
                                        <span class="spec-value">{{ component.specs?.max_gpu_length }}</span>
                                    </div>
                                    <div class="spec-item">
                                        <span class="spec-label">Radiateur</span>
                                        <span class="spec-value">{{ component.specs?.radiator_support }}</span>
                                    </div>
                                    <div class="spec-item">
                                        <span class="spec-label">Ventilateurs</span>
                                        <span class="spec-value">{{ component.specs?.fan_slots }}</span>
                                    </div>
                                </template>

                                <!-- Refroidissement -->
                                <template v-if="component.type === 'cooling'">
                                    <div class="spec-item highlight">
                                        <span class="spec-label">Type</span>
                                        <span class="spec-value">{{ component.specs?.cooling_type }}</span>
                                    </div>
                                    <div class="spec-item">
                                        <span class="spec-label">TDP max</span>
                                        <span class="spec-value">{{ component.specs?.max_tdp }}</span>
                                    </div>
                                    <div class="spec-item">
                                        <span class="spec-label">Bruit</span>
                                        <span class="spec-value">{{ component.specs?.noise_level }}</span>
                                    </div>
                                    <div class="spec-item">
                                        <span class="spec-label">Sockets</span>
                                        <span class="spec-value">{{ component.specs?.socket_support }}</span>
                                    </div>
                                </template>
                            </div>

                            <!-- Tags -->
                            <div class="component-tags">
                                <span v-if="component.socket" class="tag socket">
                                    {{ component.socket }}
                                </span>
                                <span v-if="component.specs?.ram_type" class="tag ram">
                                    {{ component.specs.ram_type }}
                                </span>
                            </div>
                        </div>

                        <!-- Indicateur de sélection -->
                        <div v-if="selectedId === component.id" class="selected-indicator">
                            <CheckIcon class="w-5 h-5" />
                        </div>
                    </div>
                </div>

                <!-- Footer -->
                <div class="p-4 border-t border-tech-border bg-tech-darker">
                    <div class="flex items-center justify-center gap-4 mb-3 text-xs">
                        <div class="flex items-center gap-1">
                            <span class="w-3 h-3 rounded-full bg-yellow-500"></span>
                            <span class="text-gray-400">Meilleure performance</span>
                        </div>
                        <div class="flex items-center gap-1">
                            <span class="w-3 h-3 rounded-full bg-green-500"></span>
                            <span class="text-gray-400">Meilleur rapport Q/P</span>
                        </div>
                    </div>
                    <button
                        @click="$emit('close')"
                        class="w-full py-3 bg-tech-card text-gray-400 rounded-xl hover:bg-tech-border hover:text-white transition-colors"
                    >
                        Fermer
                    </button>
                </div>
            </div>
        </div>
    </Teleport>
</template>

<script setup>
import { ref, computed } from 'vue';
import { 
    XMarkIcon, 
    MagnifyingGlassIcon, 
    CubeIcon,
    CheckIcon,
    TrophyIcon,
    SparklesIcon,
    CpuChipIcon,
    Square3Stack3DIcon,
    CircleStackIcon,
    BoltIcon,
    ComputerDesktopIcon,
} from '@heroicons/vue/24/outline';

const props = defineProps({
    type: {
        type: String,
        required: true,
    },
    components: {
        type: Array,
        default: () => [],
    },
    selectedId: {
        type: [Number, String],
        default: null,
    },
});

const emit = defineEmits(['select', 'close']);

const searchQuery = ref('');
const currentSort = ref('performance');

const sortOptions = [
    { id: 'performance', label: '🏆 Performance' },
    { id: 'price-asc', label: 'Prix ↑' },
    { id: 'price-desc', label: 'Prix ↓' },
];

const getTitle = computed(() => {
    const titles = {
        'motherboard': 'Sélectionner Carte Mère',
        'processor': 'Sélectionner Processeur',
        'cooling': 'Sélectionner Refroidissement',
        'ram1': 'Sélectionner RAM Slot 1',
        'ram2': 'Sélectionner RAM Slot 2',
        'ram3': 'Sélectionner RAM Slot 3',
        'ram4': 'Sélectionner RAM Slot 4',
        'gpu': 'Sélectionner Carte Graphique',
        'ssd_nvme': 'Sélectionner SSD NVMe',
        'storage_sata': 'Sélectionner Stockage SATA',
        'psu': 'Sélectionner Alimentation',
        'case': 'Sélectionner Boîtier',
        'case_fans': 'Sélectionner Ventilateurs',
    };
    return titles[props.type] || 'Sélectionner Composant';
});

const getTypeIcon = () => {
    const node = props.type;
    if (node.includes('ram')) return CircleStackIcon;
    if (node.includes('processor')) return CpuChipIcon;
    if (node.includes('motherboard')) return Square3Stack3DIcon;
    if (node.includes('gpu')) return ComputerDesktopIcon;
    if (node.includes('psu')) return BoltIcon;
    return CubeIcon;
};

const getPerformanceScore = (component) => {
    if (component.specs?.performance_score) return component.specs.performance_score;
    if (component.performance_score) return component.performance_score;
    return 50;
};

const sortedComponents = computed(() => {
    let result = [...props.components];
    
    if (searchQuery.value) {
        const query = searchQuery.value.toLowerCase();
        result = result.filter(component => {
            const searchFields = [
                component.name,
                component.brand,
                component.model,
                component.socket,
                component.chipset,
                component.specs?.wattage?.toString(),
                component.specs?.capacity,
            ].filter(Boolean).join(' ').toLowerCase();
            
            return searchFields.includes(query);
        });
    }
    
    switch (currentSort.value) {
        case 'price-asc':
            result.sort((a, b) => a.price - b.price);
            break;
        case 'price-desc':
            result.sort((a, b) => b.price - a.price);
            break;
        case 'performance':
        default:
            result.sort((a, b) => getPerformanceScore(b) - getPerformanceScore(a));
            break;
    }
    
    return result;
});

const getPerformanceColor = (score) => {
    if (score >= 80) return 'high';
    if (score >= 60) return 'medium';
    return 'low';
};

const getBestBadge = (component, index) => {
    if (props.components.length < 2) return null;
    
    const maxPerformance = Math.max(...props.components.map(c => getPerformanceScore(c)));
    const minPrice = Math.min(...props.components.map(c => c.price));
    
    if (getPerformanceScore(component) === maxPerformance) {
        return 'best-performance';
    }
    
    if (component.price === minPrice && getPerformanceScore(component) >= 50) {
        return 'best-value';
    }
    
    return null;
};

const getBadgeLabel = (badge) => {
    const labels = {
        'best-performance': 'Meilleure performance',
        'best-value': 'Meilleur rapport Q/P',
    };
    return labels[badge] || '';
};

const formatPrice = (price) => {
    return new Intl.NumberFormat('fr-FR', {
        style: 'currency',
        currency: 'EUR',
        minimumFractionDigits: 0,
    }).format(price);
};

const selectComponent = (component) => {
    emit('select', component);
};
</script>

<style scoped>
.animate-slide-in {
    animation: slideIn 0.3s ease-out;
}

@keyframes slideIn {
    from { transform: translateX(100%); }
    to { transform: translateX(0); }
}

.component-card {
    @apply relative p-4 bg-tech-card border border-tech-border rounded-xl cursor-pointer transition-all;
}

.component-card:hover {
    @apply border-expert-primary/50 bg-tech-card/80;
}

.component-card.selected {
    @apply border-expert-primary bg-expert-primary/10;
}

.component-card.best-performance {
    @apply border-yellow-500/50;
    box-shadow: 0 0 20px rgba(234, 179, 8, 0.1);
}

.component-card.best-value {
    @apply border-green-500/50;
    box-shadow: 0 0 20px rgba(34, 197, 94, 0.1);
}

.special-badge-container {
    @apply absolute -top-2 left-4 z-10;
}

.special-badge {
    @apply inline-flex items-center gap-1 px-2 py-1 text-[10px] font-bold rounded-full;
}

.special-badge.best-performance {
    @apply bg-yellow-500 text-yellow-900;
}

.special-badge.best-value {
    @apply bg-green-500 text-green-900;
}

.component-image {
    @apply w-full h-24 bg-tech-darker rounded-lg flex items-center justify-center overflow-hidden mb-3;
}

.placeholder {
    @apply w-full h-full flex items-center justify-center;
}

.component-info {
    @apply space-y-2;
}

.component-name {
    @apply text-base font-bold text-white leading-tight;
}

.component-brand {
    @apply text-xs text-gray-500;
}

.component-price {
    @apply text-xl font-bold text-expert-primary;
}

.performance-bar {
    @apply mt-3;
}

.performance-label {
    @apply flex justify-between text-xs text-gray-400 mb-1;
}

.performance-value {
    @apply font-medium text-white;
}

.bar-bg {
    @apply h-2 bg-tech-darker rounded-full overflow-hidden;
}

.bar-fill {
    @apply h-full rounded-full transition-all duration-500;
}

.bar-fill.high {
    @apply bg-gradient-to-r from-green-500 to-emerald-400;
}

.bar-fill.medium {
    @apply bg-gradient-to-r from-yellow-500 to-orange-400;
}

.bar-fill.low {
    @apply bg-gradient-to-r from-red-500 to-orange-500;
}

.specs-grid {
    @apply grid grid-cols-2 gap-2 mt-3 p-3 bg-tech-darker rounded-lg;
}

.spec-item {
    @apply flex flex-col;
}

.spec-item.highlight {
    @apply bg-expert-primary/10 -m-1 p-1 rounded;
}

.spec-label {
    @apply text-[10px] text-gray-500 uppercase tracking-wide;
}

.spec-value {
    @apply text-xs font-medium text-white;
}

.component-tags {
    @apply flex flex-wrap gap-1.5 mt-3;
}

.tag {
    @apply px-2 py-0.5 text-[10px] rounded-full font-medium;
}

.tag.socket {
    @apply bg-blue-500/20 text-blue-400;
}

.tag.ram {
    @apply bg-purple-500/20 text-purple-400;
}

.selected-indicator {
    @apply absolute top-3 right-3 w-8 h-8 bg-expert-primary rounded-full flex items-center justify-center text-white;
}
</style>