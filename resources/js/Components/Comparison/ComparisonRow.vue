<template>
    <div class="grid grid-cols-7 gap-4 items-center py-4 border-b border-tech-border">
        <!-- Icône et label -->
        <div class="col-span-1 flex items-center gap-2 text-gray-400">
            <span v-if="icon === '€'" class="text-lg">€</span>
            <ScaleIcon v-else-if="icon === 'weight'" class="w-5 h-5" />
            <BoltIcon v-else-if="icon === 'battery'" class="w-5 h-5" />
            <ComputerDesktopIcon v-else-if="icon === 'screen'" class="w-5 h-5" />
            <CpuChipIcon v-else-if="icon === 'cpu'" class="w-5 h-5" />
            <span v-else class="w-5 h-5">💾</span>
            <span class="text-sm font-medium">{{ label }}</span>
        </div>

        <!-- Valeur Laptop 1 -->
        <div class="col-span-3">
            <div 
                :class="[
                    'rounded-lg p-3',
                    winner === 1 ? 'bg-novice-primary/20' : 'bg-transparent'
                ]"
            >
                <p :class="['font-semibold', winner === 1 ? 'text-novice-primary' : 'text-white']">
                    {{ value1 }}
                </p>
                <p v-if="subtitle1" class="text-sm text-gray-400">{{ subtitle1 }}</p>
                
                <!-- Badge optionnel -->
                <span 
                    v-if="badge1"
                    :class="[
                        'inline-flex items-center gap-1 mt-1 px-2 py-0.5 rounded text-xs font-medium',
                        badge1.color === 'green' ? 'bg-green-500/20 text-green-400' : 'bg-blue-500/20 text-blue-400'
                    ]"
                >
                    {{ badge1.text }}
                </span>

                <!-- Barre de progression optionnelle -->
                <div v-if="showBar" class="mt-2 h-2 bg-tech-darker rounded-full overflow-hidden">
                    <div 
                        class="h-full rounded-full transition-all"
                        :class="winner === 1 ? 'bg-novice-primary' : 'bg-purple-500'"
                        :style="{ width: (barValue1 / barMax * 100) + '%' }"
                    ></div>
                </div>
            </div>
        </div>

        <!-- Valeur Laptop 2 -->
        <div class="col-span-3">
            <div 
                :class="[
                    'rounded-lg p-3',
                    winner === 2 ? 'bg-novice-primary/20' : 'bg-transparent'
                ]"
            >
                <p :class="['font-semibold', winner === 2 ? 'text-novice-primary' : 'text-white']">
                    {{ value2 }}
                </p>
                <p v-if="subtitle2" class="text-sm text-gray-400">{{ subtitle2 }}</p>

                <!-- Badge optionnel -->
                <span 
                    v-if="badge2"
                    :class="[
                        'inline-flex items-center gap-1 mt-1 px-2 py-0.5 rounded text-xs font-medium',
                        badge2.color === 'green' ? 'bg-green-500/20 text-green-400' : 'bg-blue-500/20 text-blue-400'
                    ]"
                >
                    {{ badge2.text }}
                </span>

                <!-- Barre de progression optionnelle -->
                <div v-if="showBar" class="mt-2 h-2 bg-tech-darker rounded-full overflow-hidden">
                    <div 
                        class="h-full rounded-full transition-all"
                        :class="winner === 2 ? 'bg-novice-primary' : 'bg-purple-500'"
                        :style="{ width: (barValue2 / barMax * 100) + '%' }"
                    ></div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { 
    ScaleIcon, 
    BoltIcon, 
    ComputerDesktopIcon,
    CpuChipIcon 
} from '@heroicons/vue/24/outline';

defineProps({
    icon: String,
    label: String,
    value1: String,
    value2: String,
    subtitle1: String,
    subtitle2: String,
    winner: Number,
    badge1: Object,
    badge2: Object,
    showBar: Boolean,
    barValue1: Number,
    barValue2: Number,
    barMax: {
        type: Number,
        default: 100,
    },
    highlightWinner: Boolean,
});
</script>