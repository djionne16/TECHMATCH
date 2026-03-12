<template>
    <div 
        :class="[
            'component-node',
            selectedComponent ? 'selected' : 'empty',
            data.required && !selectedComponent ? 'required' : ''
        ]"
    >
        <!-- Handles (points de connexion) -->
        <Handle type="target" :position="Position.Top" />
        <Handle type="source" :position="Position.Bottom" />
        <Handle type="target" :position="Position.Left" />
        <Handle type="source" :position="Position.Right" />

        <!-- Contenu -->
        <div class="node-content">
            <!-- État VIDE -->
            <template v-if="!selectedComponent">
                <div class="icon-wrapper">
                    <component :is="getIcon(data.icon)" class="w-6 h-6 text-gray-400" />
                </div>
                <p class="node-label">{{ data.label }}</p>
                <p v-if="data.required" class="required-badge">Requis</p>
            </template>

            <!-- État SÉLECTIONNÉ -->
            <template v-else>
                <!-- Image du composant -->
                <div class="component-image">
                    <img 
                        v-if="selectedComponent.image_url" 
                        :src="selectedComponent.image_url" 
                        :alt="selectedComponent.name"
                    />
                    <div v-else class="image-placeholder">
                        <component :is="getIcon(data.icon)" class="w-8 h-8 text-gray-500" />
                    </div>
                </div>

                <!-- Nom -->
                <p class="component-name">{{ selectedComponent.name }}</p>
                
                <!-- Prix -->
                <p class="component-price">{{ formatPrice(selectedComponent.price) }}</p>
                
                <!-- Tags -->
                <div class="component-tags">
                    <span v-if="selectedComponent.socket" class="tag">{{ selectedComponent.socket }}</span>
                    <span v-if="selectedComponent.chipset" class="tag">{{ selectedComponent.chipset }}</span>
                    <span v-if="selectedComponent.specs?.wattage" class="tag">{{ selectedComponent.specs.wattage }}W</span>
                    <span v-if="selectedComponent.specs?.capacity" class="tag">{{ selectedComponent.specs.capacity }}</span>
                    <span v-if="selectedComponent.vram" class="tag">{{ selectedComponent.vram }}Go</span>
                    <span v-if="selectedComponent.cores" class="tag">{{ selectedComponent.cores }} cœurs</span>
                </div>

                <!-- Badge sélectionné -->
                <div class="selected-badge">
                    <CheckIcon class="w-3 h-3" />
                </div>
            </template>
        </div>
    </div>
</template>

<script setup>
import { Handle, Position } from '@vue-flow/core';
import { 
    CpuChipIcon, 
    Square3Stack3DIcon,
    CircleStackIcon,
    CubeIcon,
    BoltIcon,
    SparklesIcon,
    ComputerDesktopIcon,
    CheckIcon,
} from '@heroicons/vue/24/outline';

defineProps({
    data: {
        type: Object,
        required: true,
    },
    selectedComponent: {
        type: Object,
        default: null,
    },
});

const getIcon = (iconName) => {
    const icons = {
        'cpu': CpuChipIcon,
        'motherboard': Square3Stack3DIcon,
        'memory': CircleStackIcon,
        'storage': CubeIcon,
        'power': BoltIcon,
        'fan': SparklesIcon,
        'gpu': ComputerDesktopIcon,
        'case': CubeIcon,
    };
    return icons[iconName] || CubeIcon;
};

const formatPrice = (price) => {
    return new Intl.NumberFormat('fr-FR', {
        style: 'currency',
        currency: 'EUR',
        minimumFractionDigits: 0,
    }).format(price);
};
</script>

<style scoped>
.component-node {
    background: #1B2838;
    border-radius: 12px;
    min-width: 180px;
    max-width: 200px;
    cursor: pointer;
    transition: all 0.3s ease;
    position: relative;
}

/* État vide */
.component-node.empty {
    border: 2px dashed #2D3E50;
}

.component-node.empty:hover {
    border-color: #8A2BE2;
    background: rgba(138, 43, 226, 0.05);
}

/* État requis */
.component-node.required {
    border-color: #F59E0B;
}

/* État sélectionné */
.component-node.selected {
    border: 2px solid #8A2BE2;
    box-shadow: 0 0 20px rgba(138, 43, 226, 0.3);
}

.node-content {
    padding: 16px;
    text-align: center;
}

.icon-wrapper {
    width: 48px;
    height: 48px;
    margin: 0 auto 12px;
    background: #0D1B2A;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.node-label {
    font-size: 13px;
    font-weight: 500;
    color: white;
    line-height: 1.3;
}

.required-badge {
    margin-top: 8px;
    font-size: 10px;
    color: #F59E0B;
    background: rgba(245, 158, 11, 0.1);
    padding: 2px 8px;
    border-radius: 10px;
    display: inline-block;
}

/* Composant sélectionné */
.component-image {
    width: 100%;
    height: 60px;
    background: #0D1B2A;
    border-radius: 8px;
    margin-bottom: 10px;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
}

.component-image img {
    max-width: 100%;
    max-height: 100%;
    object-fit: contain;
}

.image-placeholder {
    display: flex;
    align-items: center;
    justify-content: center;
}

.component-name {
    font-size: 12px;
    font-weight: 700;
    color: white;
    line-height: 1.2;
    margin-bottom: 4px;
}

.component-price {
    font-size: 18px;
    font-weight: 700;
    color: #8A2BE2;
    margin-bottom: 8px;
}

.component-tags {
    display: flex;
    flex-wrap: wrap;
    gap: 4px;
    justify-content: center;
}

.tag {
    font-size: 9px;
    padding: 2px 6px;
    background: #0D1B2A;
    color: #9CA3AF;
    border-radius: 8px;
}

.selected-badge {
    position: absolute;
    top: -8px;
    right: -8px;
    width: 20px;
    height: 20px;
    background: #10B981;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
}

/* Handles */
:deep(.vue-flow__handle) {
    width: 10px;
    height: 10px;
    background: #8A2BE2;
    border: 2px solid #1B2838;
}
</style>