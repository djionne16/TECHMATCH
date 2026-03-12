<template>
    <Teleport to="body">
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4">
            <!-- Overlay -->
            <div 
                class="absolute inset-0 bg-black/70 backdrop-blur-sm"
                @click="$emit('close')"
            ></div>

            <!-- Modal -->
            <div class="relative w-full max-w-3xl max-h-[90vh] bg-tech-dark border border-tech-border rounded-2xl overflow-hidden flex flex-col animate-scale-in">
                <!-- Header -->
                <div class="p-6 border-b border-tech-border bg-gradient-to-r from-expert-primary/20 to-transparent">
                    <div class="flex items-center justify-between">
                        <div>
                            <h2 class="text-2xl font-bold text-white">Récapitulatif de configuration</h2>
                            <p class="text-gray-400 text-sm mt-1">{{ componentCount }} composants sélectionnés</p>
                        </div>
                        <button 
                            @click="$emit('close')"
                            class="p-2 text-gray-400 hover:text-white hover:bg-tech-card rounded-lg transition-colors"
                        >
                            <XMarkIcon class="w-6 h-6" />
                        </button>
                    </div>
                </div>

                <!-- Content -->
                <div class="flex-1 overflow-y-auto p-6">
                    <!-- Nom de la configuration -->
                    <div class="mb-6">
                        <label class="block text-sm text-gray-400 mb-2">Nom de la configuration</label>
                        <input 
                            v-model="configName"
                            type="text"
                            placeholder="Ma configuration gaming..."
                            class="w-full px-4 py-3 bg-tech-card border border-tech-border rounded-xl text-white placeholder-gray-500 focus:outline-none focus:border-expert-primary transition-colors"
                        />
                    </div>

                    <!-- Liste des composants -->
                    <div class="space-y-3">
                        <div 
                            v-for="(component, key) in filteredComponents" 
                            :key="key"
                            class="flex items-center gap-4 p-4 bg-tech-card rounded-xl border border-tech-border"
                        >
                            <!-- Icône -->
                            <div class="w-12 h-12 rounded-lg bg-tech-darker flex items-center justify-center flex-shrink-0">
                                <component :is="getTypeIcon(key)" class="w-6 h-6 text-expert-primary" />
                            </div>

                            <!-- Info -->
                            <div class="flex-1 min-w-0">
                                <p class="text-xs text-expert-primary font-medium uppercase">{{ getTypeLabel(key) }}</p>
                                <p class="text-white font-medium truncate">{{ component.name }}</p>
                                <p class="text-xs text-gray-500">{{ component.brand }}</p>
                            </div>

                            <!-- Prix -->
                            <div class="text-right">
                                <p class="text-lg font-bold text-white">{{ formatPrice(component.price) }}</p>
                            </div>
                        </div>

                        <!-- Message si vide -->
                        <div v-if="componentCount === 0" class="text-center py-10">
                            <CubeIcon class="w-16 h-16 text-gray-600 mx-auto mb-4" />
                            <p class="text-gray-400">Aucun composant sélectionné</p>
                            <p class="text-sm text-gray-500 mt-1">Cliquez sur les nœuds pour ajouter des composants</p>
                        </div>
                    </div>

                    <!-- Performance moyenne -->
                    <div v-if="componentCount > 0" class="mt-6 p-4 bg-gradient-to-r from-expert-primary/10 to-purple-500/10 rounded-xl border border-expert-primary/30">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-sm text-gray-400">Performance moyenne</span>
                            <span class="text-lg font-bold text-expert-primary">{{ averagePerformance }}/100</span>
                        </div>
                        <div class="h-2 bg-tech-darker rounded-full overflow-hidden">
                            <div 
                                class="h-full rounded-full transition-all duration-500"
                                :class="performanceBarColor"
                                :style="{ width: averagePerformance + '%' }"
                            ></div>
                        </div>
                    </div>
                </div>

                <!-- Footer avec total et actions -->
                <div class="p-6 border-t border-tech-border bg-tech-darker">
                    <!-- Total -->
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <p class="text-sm text-gray-400">Total TTC</p>
                            <p class="text-3xl font-bold text-white">{{ formatPrice(totalPrice) }}</p>
                            <p class="text-xs text-gray-500">TVA incluse (20%)</p>
                        </div>
                        <div class="text-right">
                            <p class="text-sm text-gray-400">HT</p>
                            <p class="text-lg text-gray-300">{{ formatPrice(totalPrice / 1.20) }}</p>
                        </div>
                    </div>

                    <!-- Boutons -->
                    <div class="flex gap-3">
                        <button
                            @click="$emit('close')"
                            class="flex-1 py-3 bg-tech-card text-gray-400 rounded-xl hover:bg-tech-border hover:text-white transition-colors"
                        >
                            Continuer la configuration
                        </button>
                        <button
                            @click="downloadPDF"
                            :disabled="componentCount === 0 || isGenerating"
                            :class="[
                                'flex-1 py-3 rounded-xl font-medium transition-all flex items-center justify-center gap-2',
                                componentCount > 0 && !isGenerating
                                    ? 'bg-gradient-to-r from-expert-primary to-purple-500 text-white hover:opacity-90'
                                    : 'bg-gray-700 text-gray-500 cursor-not-allowed'
                            ]"
                        >
                            <ArrowDownTrayIcon v-if="!isGenerating" class="w-5 h-5" />
                            <svg v-else class="animate-spin w-5 h-5" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            {{ isGenerating ? 'Génération...' : 'Télécharger le devis PDF' }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </Teleport>
</template>

<script setup>
import { ref, computed } from 'vue';
import { 
    XMarkIcon, 
    ArrowDownTrayIcon,
    CubeIcon,
    CpuChipIcon,
    Square3Stack3DIcon,
    CircleStackIcon,
    ComputerDesktopIcon,
    BoltIcon,
    SparklesIcon,
} from '@heroicons/vue/24/outline';
import axios from 'axios';

const props = defineProps({
    selectedComponents: {
        type: Object,
        required: true,
    },
    totalPrice: {
        type: Number,
        default: 0,
    },
});

const emit = defineEmits(['close', 'download-pdf']);

const configName = ref('Configuration PC Gaming');
const isGenerating = ref(false);

// Labels des types
const typeLabels = {
    'motherboard': 'Carte Mère',
    'processor': 'Processeur',
    'cooling': 'Refroidissement CPU',
    'ram1': 'RAM Slot 1',
    'ram2': 'RAM Slot 2',
    'ram3': 'RAM Slot 3',
    'ram4': 'RAM Slot 4',
    'gpu': 'Carte Graphique',
    'ssd_nvme': 'SSD NVMe',
    'storage_sata': 'Stockage SATA',
    'psu': 'Alimentation',
    'case': 'Boîtier',
    'case_fans': 'Ventilateurs Boîtier',
};

// Filtrer les composants non null
const filteredComponents = computed(() => {
    const result = {};
    for (const key in props.selectedComponents) {
        if (props.selectedComponents[key] !== null) {
            result[key] = props.selectedComponents[key];
        }
    }
    return result;
});

// Nombre de composants
const componentCount = computed(() => {
    return Object.keys(filteredComponents.value).length;
});

// Performance moyenne
const averagePerformance = computed(() => {
    const components = Object.values(filteredComponents.value);
    if (components.length === 0) return 0;

    let total = 0;
    let count = 0;

    components.forEach(component => {
        const score = component.specs?.performance_score || component.performance_score || 50;
        total += score;
        count++;
    });

    return count > 0 ? Math.round(total / count) : 0;
});

// Couleur de la barre de performance
const performanceBarColor = computed(() => {
    if (averagePerformance.value >= 80) return 'bg-gradient-to-r from-green-500 to-emerald-400';
    if (averagePerformance.value >= 60) return 'bg-gradient-to-r from-yellow-500 to-orange-400';
    return 'bg-gradient-to-r from-red-500 to-orange-500';
});

// Icône selon le type
const getTypeIcon = (type) => {
    if (type.includes('ram')) return CircleStackIcon;
    if (type.includes('processor')) return CpuChipIcon;
    if (type.includes('motherboard')) return Square3Stack3DIcon;
    if (type.includes('gpu')) return ComputerDesktopIcon;
    if (type.includes('psu')) return BoltIcon;
    if (type.includes('cooling') || type.includes('fans')) return SparklesIcon;
    return CubeIcon;
};

// Label du type
const getTypeLabel = (type) => {
    return typeLabels[type] || 'Composant';
};

// Format prix
const formatPrice = (price) => {
    return new Intl.NumberFormat('fr-FR', {
        style: 'currency',
        currency: 'EUR',
        minimumFractionDigits: 0,
    }).format(price);
};

// Télécharger le PDF
const downloadPDF = async () => {
    if (componentCount.value === 0) return;

    isGenerating.value = true;

    try {
        const response = await axios.post('/expert/generate-pdf', {
            components: filteredComponents.value,
            configName: configName.value,
        }, {
            responseType: 'blob',
        });

        // Créer un lien de téléchargement
        const url = window.URL.createObjectURL(new Blob([response.data]));
        const link = document.createElement('a');
        link.href = url;
        link.setAttribute('download', `Devis-TechMatch-${new Date().toISOString().split('T')[0]}.pdf`);
        document.body.appendChild(link);
        link.click();
        link.remove();
        window.URL.revokeObjectURL(url);

    } catch (error) {
        console.error('Erreur lors de la génération du PDF:', error);
        alert('Une erreur est survenue lors de la génération du PDF. Veuillez réessayer.');
    } finally {
        isGenerating.value = false;
    }
};
</script>

<style scoped>
.animate-scale-in {
    animation: scaleIn 0.2s ease-out;
}

@keyframes scaleIn {
    from { 
        opacity: 0;
        transform: scale(0.95);
    }
    to { 
        opacity: 1;
        transform: scale(1);
    }
}
</style>
