<template>
    <AppLayout>
        
        <!-- Zone Vue Flow -->
        <div class="h-[calc(100vh-180px)] relative">
            <VueFlow
                v-model:nodes="nodes"
                v-model:edges="edges"
                :default-viewport="{ zoom: 0.7, x: 50, y: 30 }"
                fit-view-on-init
                class="bg-tech-darker"
            >
                <!-- Nœud personnalisé -->
                <template #node-component="nodeProps">
                    <div @click="onNodeClick(nodeProps)">
                        <ComponentNode 
                            :data="nodeProps.data" 
                            :selected-component="selectedComponents[nodeProps.id]"
                        />
                    </div>
                </template>

                <Background :gap="20" :size="1" pattern-color="#1e3a5f" />
                <MiniMap position="bottom-right" :pannable="true" :zoomable="true" />
                <Controls position="bottom-left" />
            </VueFlow>

            <!-- Barre de prix total -->
            <div class="absolute bottom-4 left-1/2 -translate-x-1/2 z-10">
                <div class="bg-tech-card border border-tech-border rounded-xl px-6 py-3 shadow-xl flex items-center gap-6">
                    <div class="flex items-center gap-2">
                        <ShoppingCartIcon class="w-5 h-5 text-expert-primary" />
                        <span class="text-gray-400">Total :</span>
                        <span class="text-2xl font-bold text-expert-primary">{{ formatPrice(totalPrice) }}</span>
                    </div>
                    <div class="flex items-center gap-2 text-sm text-gray-400">
                        <span>{{ selectedCount }}/{{ totalSlots }} composants</span>
                    </div>
                    <button
                        @click="showSummary = true"
                        :disabled="selectedCount === 0"
                        :class="[
                            'px-4 py-2 rounded-lg font-medium transition-all flex items-center gap-2',
                            selectedCount > 0
                                ? 'bg-expert-primary text-white hover:bg-expert-secondary'
                                : 'bg-gray-700 text-gray-500 cursor-not-allowed'
                        ]"
                    >
                        <DocumentTextIcon class="w-4 h-4" />
                        Voir le récapitulatif
                    </button>
                </div>
            </div>
        </div>

        <!-- Modal de sélection -->
        <ComponentSelectorModal
            v-if="showSelector"
            :type="selectedNodeId"
            :components="getComponentsForNode(selectedNodeId)"
            :selected-id="selectedComponents[selectedNodeId]?.id"
            @select="handleComponentSelect"
            @close="showSelector = false"
        />

        <!-- Modal récapitulatif -->
        <SummaryModal
            v-if="showSummary"
            :selected-components="selectedComponents"
            :total-price="totalPrice"
            @close="showSummary = false"
            @download-pdf="downloadPDF"
        />
    </AppLayout>
</template>

<script setup>
import { ref, computed, reactive } from 'vue';
import { VueFlow } from '@vue-flow/core';
import { Background } from '@vue-flow/background';
import { MiniMap } from '@vue-flow/minimap';
import { Controls } from '@vue-flow/controls';
import '@vue-flow/core/dist/style.css';
import '@vue-flow/core/dist/theme-default.css';
import '@vue-flow/minimap/dist/style.css';
import '@vue-flow/controls/dist/style.css';

import AppLayout from '@/Components/Layout/AppLayout.vue';
import ComponentNode from '@/Components/Expert/ComponentNode.vue';
import ComponentSelectorModal from '@/Components/Expert/ComponentSelectorModal.vue';
import SummaryModal from '@/Components/Expert/SummaryModal.vue';

import {
    Squares2X2Icon,
    CpuChipIcon,
    SparklesIcon,
    CircleStackIcon,
    Square3Stack3DIcon,
    ComputerDesktopIcon,
    BoltIcon,
    CubeIcon,
    ShoppingCartIcon,
    DocumentTextIcon,
} from '@heroicons/vue/24/outline';

// Props depuis Laravel
const props = defineProps({
    components: {
        type: Object,
        default: () => ({})
    }
});

// ============================================
// ÉTAT
// ============================================

const showSelector = ref(false);
const showSummary = ref(false);
const selectedNodeId = ref(null);
const activeFilter = ref('all');

// Composants sélectionnés (réactif)
const selectedComponents = reactive({
    motherboard: null,
    processor: null,
    cooling: null,
    ram1: null,
    ram2: null,
    ram3: null,
    ram4: null,
    gpu: null,
    ssd_nvme: null,
    storage_sata: null,
    psu: null,
    case: null,
    case_fans: null,
});

// ============================================
// FILTRES
// ============================================



// ============================================
// NŒUDS VUE FLOW
// ============================================

const nodes = ref([
    {
        id: 'motherboard',
        type: 'component',
        position: { x: 500, y: 300 },
        data: { label: 'Sélectionner Carte Mère', type: 'motherboard', icon: 'motherboard', required: true },
    },
    {
        id: 'processor',
        type: 'component',
        position: { x: 750, y: 100 },
        data: { label: 'Sélectionner Processeur', type: 'processor', icon: 'cpu', required: true },
    },
    {
        id: 'cooling',
        type: 'component',
        position: { x: 450, y: 50 },
        data: { label: 'Sélectionner Refroidissement CPU', type: 'cooling', icon: 'fan', required: true },
    },
    {
        id: 'ram1',
        type: 'component',
        position: { x: 550, y: 150 },
        data: { label: 'Sélectionner RAM Slot 1', type: 'ram', icon: 'memory', required: true },
    },
    {
        id: 'ram2',
        type: 'component',
        position: { x: 950, y: 150 },
        data: { label: 'Sélectionner RAM Slot 2', type: 'ram', icon: 'memory', required: false },
    },
    {
        id: 'ram3',
        type: 'component',
        position: { x: 250, y: 400 },
        data: { label: 'Sélectionner RAM Slot 3', type: 'ram', icon: 'memory', required: false },
    },
    {
        id: 'ram4',
        type: 'component',
        position: { x: 850, y: 400 },
        data: { label: 'Sélectionner RAM Slot 4', type: 'ram', icon: 'memory', required: false },
    },
    {
        id: 'ssd_nvme',
        type: 'component',
        position: { x: 200, y: 200 },
        data: { label: 'Sélectionner SSD NVMe', type: 'storage', icon: 'storage', required: true },
    },
    {
        id: 'storage_sata',
        type: 'component',
        position: { x: 350, y: 550 },
        data: { label: 'Sélectionner Stockage SATA', type: 'storage', icon: 'storage', required: false },
    },
    {
        id: 'gpu',
        type: 'component',
        position: { x: 600, y: 500 },
        data: { label: 'Sélectionner Carte Graphique', type: 'gpu', icon: 'gpu', required: false },
    },
    {
        id: 'case',
        type: 'component',
        position: { x: 650, y: 650 },
        data: { label: 'Sélectionner Boîtier PC', type: 'case', icon: 'case', required: true },
    },
    {
        id: 'psu',
        type: 'component',
        position: { x: 950, y: 500 },
        data: { label: 'Sélectionner Alimentation', type: 'psu', icon: 'power', required: true },
    },
    {
        id: 'case_fans',
        type: 'component',
        position: { x: 1050, y: 250 },
        data: { label: 'Sélectionner Ventilateurs Boîtier', type: 'cooling', icon: 'fan', required: false },
    },
]);

// ============================================
// CONNEXIONS
// ============================================

const edges = ref([
    { id: 'e-cpu-mb', source: 'processor', target: 'motherboard', type: 'smoothstep', animated: true, style: { stroke: '#10B981' } },
    { id: 'e-cool-cpu', source: 'cooling', target: 'processor', type: 'smoothstep', animated: true, style: { stroke: '#06B6D4' } },
    { id: 'e-ram1-mb', source: 'ram1', target: 'motherboard', type: 'smoothstep', animated: true, style: { stroke: '#F59E0B' } },
    { id: 'e-ram2-mb', source: 'ram2', target: 'motherboard', type: 'smoothstep', animated: true, style: { stroke: '#F59E0B' } },
    { id: 'e-ram3-mb', source: 'ram3', target: 'motherboard', type: 'smoothstep', animated: true, style: { stroke: '#F59E0B' } },
    { id: 'e-ram4-mb', source: 'ram4', target: 'motherboard', type: 'smoothstep', animated: true, style: { stroke: '#F59E0B' } },
    { id: 'e-ssd-mb', source: 'ssd_nvme', target: 'motherboard', type: 'smoothstep', animated: true, style: { stroke: '#8B5CF6' } },
    { id: 'e-sata-mb', source: 'storage_sata', target: 'motherboard', type: 'smoothstep', animated: true, style: { stroke: '#8B5CF6' } },
    { id: 'e-gpu-mb', source: 'gpu', target: 'motherboard', type: 'smoothstep', animated: true, style: { stroke: '#EC4899' } },
    { id: 'e-case-mb', source: 'case', target: 'motherboard', type: 'smoothstep', animated: true, style: { stroke: '#6B7280' } },
    { id: 'e-psu-mb', source: 'psu', target: 'motherboard', type: 'smoothstep', animated: true, style: { stroke: '#EF4444' } },
    { id: 'e-psu-gpu', source: 'psu', target: 'gpu', type: 'smoothstep', animated: true, style: { stroke: '#EF4444' } },
    { id: 'e-fans-case', source: 'case_fans', target: 'case', type: 'smoothstep', animated: true, style: { stroke: '#06B6D4' } },
]);

// ============================================
// COMPUTED
// ============================================

const totalPrice = computed(() => {
    let total = 0;
    for (const key in selectedComponents) {
        if (selectedComponents[key] && selectedComponents[key].price) {
            total += Number(selectedComponents[key].price);
        }
    }
    return total;
});

const selectedCount = computed(() => {
    let count = 0;
    for (const key in selectedComponents) {
        if (selectedComponents[key] !== null) {
            count++;
        }
    }
    return count;
});

const totalSlots = computed(() => {
    return Object.keys(selectedComponents).length;
});

// ============================================
// MÉTHODES
// ============================================

const formatPrice = (price) => {
    return new Intl.NumberFormat('fr-FR', {
        style: 'currency',
        currency: 'EUR',
        minimumFractionDigits: 0,
    }).format(price);
};

const onNodeClick = (nodeProps) => {
    selectedNodeId.value = nodeProps.id;
    showSelector.value = true;
};

const getComponentsForNode = (nodeId) => {
    if (!nodeId) return [];
    
    const node = nodes.value.find(n => n.id === nodeId);
    if (!node) return [];
    
    const type = node.data.type;
    return props.components[type] || [];
};

const handleComponentSelect = (component) => {
    if (selectedNodeId.value) {
        selectedComponents[selectedNodeId.value] = component;
        
        // Mettre à jour les données du nœud pour forcer le re-render
        const nodeIndex = nodes.value.findIndex(n => n.id === selectedNodeId.value);
        if (nodeIndex !== -1) {
            nodes.value[nodeIndex] = {
                ...nodes.value[nodeIndex],
                data: {
                    ...nodes.value[nodeIndex].data,
                    selectedComponent: component,
                }
            };
        }
    }
    showSelector.value = false;
};

const downloadPDF = () => {
    alert('Fonctionnalité export PDF à venir !');
};
</script>

<style>
.vue-flow__minimap {
    background-color: #1B2838 !important;
    border: 1px solid #2D3E50 !important;
    border-radius: 8px !important;
}

.vue-flow__controls {
    background-color: #1B2838 !important;
    border: 1px solid #2D3E50 !important;
    border-radius: 8px !important;
}

.vue-flow__controls-button {
    background-color: #1B2838 !important;
    border-color: #2D3E50 !important;
    color: white !important;
}

.vue-flow__controls-button:hover {
    background-color: #2D3E50 !important;
}

.scrollbar-hide::-webkit-scrollbar {
    display: none;
}
.scrollbar-hide {
    -ms-overflow-style: none;
    scrollbar-width: none;
}
</style>