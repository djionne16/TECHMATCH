<template>
    <div class="gauge-container">
        <div 
            :class="['gauge-fill', gaugeClass]"
            :style="{ width: `${clampedValue}%` }"
        ></div>
    </div>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({
    value: {
        type: Number,
        default: 0,
    },
    color: {
        type: String,
        default: 'novice', // 'novice', 'expert', 'success'
    },
});

const clampedValue = computed(() => {
    return Math.min(100, Math.max(0, props.value));
});

const gaugeClass = computed(() => {
    switch (props.color) {
        case 'novice':
            return 'gauge-novice';
        case 'expert':
            return 'gauge-expert';
        case 'success':
            return 'gauge-success';
        default:
            return 'gauge-novice';
    }
});
</script>
