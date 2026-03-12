<template>
    <nav class="mb-6">
        <ol class="flex items-center gap-2 text-sm flex-wrap">
            <li v-for="(item, index) in items" :key="index" class="flex items-center gap-2">
                <!-- Lien ou texte -->
                <a 
                    v-if="item.href && index < items.length - 1"
                    :href="item.href"
                    class="text-gray-400 hover:text-white transition-colors flex items-center gap-1"
                >
                    <component v-if="item.icon" :is="item.icon" class="w-4 h-4" />
                    {{ item.label }}
                </a>
                <span 
                    v-else
                    :class="index === items.length - 1 ? 'text-novice-primary font-medium' : 'text-gray-400'"
                    class="flex items-center gap-1"
                >
                    <component v-if="item.icon" :is="item.icon" class="w-4 h-4" />
                    {{ item.label }}
                </span>
                
                <!-- Séparateur -->
                <ChevronRightIcon 
                    v-if="index < items.length - 1" 
                    class="w-4 h-4 text-gray-600"
                />
            </li>
        </ol>
    </nav>
</template>

<script setup>
import { ChevronRightIcon } from '@heroicons/vue/24/outline';

defineProps({
    items: {
        type: Array,
        required: true,
    }
});
</script>