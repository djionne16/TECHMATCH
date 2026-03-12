<template>
    <div class="mb-6">
        <div class="flex items-center gap-4">
            <!-- Usage -->
            <div class="relative" ref="usageRef">
                <button 
                    @click="toggleDropdown('usage')"
                    class="flex items-center gap-2 px-4 py-2 bg-tech-card border border-tech-border rounded-lg text-white text-sm hover:border-novice-primary transition-all"
                >
                    <ComputerDesktopIcon class="w-4 h-4 text-novice-primary" />
                    <span>{{ getUsageLabel(localFilters.usage) }}</span>
                    <ChevronDownIcon class="w-4 h-4 text-gray-400" />
                </button>
                
                <!-- Dropdown Usage -->
                <div 
                    v-if="openDropdown === 'usage'"
                    class="absolute top-full left-0 mt-2 w-64 bg-tech-card border border-tech-border rounded-lg shadow-xl z-50 overflow-hidden"
                >
                    <div class="p-2 border-b border-tech-border">
                        <div class="relative">
                            <MagnifyingGlassIcon class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" />
                            <input 
                                type="text"
                                v-model="searchUsage"
                                placeholder="Rechercher..."
                                class="w-full pl-9 pr-3 py-2 bg-tech-darker border border-tech-border rounded-lg text-white text-sm placeholder-gray-500 focus:border-novice-primary focus:outline-none"
                            />
                        </div>
                    </div>
                    <div class="max-h-48 overflow-y-auto">
                        <button 
                            v-for="option in filteredUsageOptions"
                            :key="option.value"
                            @click="selectFilter('usage', option.value)"
                            :class="[
                                'w-full flex items-center gap-3 px-4 py-2.5 text-sm text-left transition-all',
                                localFilters.usage === option.value 
                                    ? 'bg-novice-primary/20 text-novice-primary' 
                                    : 'text-white hover:bg-tech-darker'
                            ]"
                        >
                            <component :is="option.icon" class="w-4 h-4" />
                            {{ option.label }}
                            <CheckIcon v-if="localFilters.usage === option.value" class="w-4 h-4 ml-auto" />
                        </button>
                    </div>
                </div>
            </div>

            <!-- Marque -->
            <div class="relative" ref="brandRef">
                <button 
                    @click="toggleDropdown('brand')"
                    class="flex items-center gap-2 px-4 py-2 bg-tech-card border border-tech-border rounded-lg text-white text-sm hover:border-novice-primary transition-all"
                >
                    <TagIcon class="w-4 h-4 text-novice-primary" />
                    <span>{{ localFilters.brand || 'Marque' }}</span>
                    <ChevronDownIcon class="w-4 h-4 text-gray-400" />
                </button>
                
                <!-- Dropdown Marque -->
                <div 
                    v-if="openDropdown === 'brand'"
                    class="absolute top-full left-0 mt-2 w-64 bg-tech-card border border-tech-border rounded-lg shadow-xl z-50 overflow-hidden"
                >
                    <div class="p-2 border-b border-tech-border">
                        <div class="relative">
                            <MagnifyingGlassIcon class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" />
                            <input 
                                type="text"
                                v-model="searchBrand"
                                placeholder="Rechercher une marque..."
                                class="w-full pl-9 pr-3 py-2 bg-tech-darker border border-tech-border rounded-lg text-white text-sm placeholder-gray-500 focus:border-novice-primary focus:outline-none"
                                @keyup.enter="selectCustomBrand"
                            />
                        </div>
                    </div>
                    <div class="max-h-48 overflow-y-auto">
                        <button 
                            @click="selectFilter('brand', '')"
                            :class="[
                                'w-full flex items-center gap-3 px-4 py-2.5 text-sm text-left transition-all',
                                !localFilters.brand 
                                    ? 'bg-novice-primary/20 text-novice-primary' 
                                    : 'text-white hover:bg-tech-darker'
                            ]"
                        >
                            Toutes les marques
                            <CheckIcon v-if="!localFilters.brand" class="w-4 h-4 ml-auto" />
                        </button>
                        <button 
                            v-for="brand in filteredBrandOptions"
                            :key="brand"
                            @click="selectFilter('brand', brand)"
                            :class="[
                                'w-full flex items-center gap-3 px-4 py-2.5 text-sm text-left transition-all',
                                localFilters.brand === brand 
                                    ? 'bg-novice-primary/20 text-novice-primary' 
                                    : 'text-white hover:bg-tech-darker'
                            ]"
                        >
                            {{ brand }}
                            <CheckIcon v-if="localFilters.brand === brand" class="w-4 h-4 ml-auto" />
                        </button>
                    </div>
                </div>
            </div>

            <!-- Stockage -->
            <div class="relative" ref="storageRef">
                <button 
                    @click="toggleDropdown('storage')"
                    class="flex items-center gap-2 px-4 py-2 bg-tech-card border border-tech-border rounded-lg text-white text-sm hover:border-novice-primary transition-all"
                >
                    <CircleStackIcon class="w-4 h-4 text-novice-primary" />
                    <span>{{ getStorageLabel(localFilters.storage) }}</span>
                    <ChevronDownIcon class="w-4 h-4 text-gray-400" />
                </button>
                
                <!-- Dropdown Stockage -->
                <div 
                    v-if="openDropdown === 'storage'"
                    class="absolute top-full left-0 mt-2 w-64 bg-tech-card border border-tech-border rounded-lg shadow-xl z-50 overflow-hidden"
                >
                    <div class="p-2 border-b border-tech-border">
                        <div class="relative">
                            <MagnifyingGlassIcon class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" />
                            <input 
                                type="text"
                                v-model="searchStorage"
                                placeholder="Rechercher..."
                                class="w-full pl-9 pr-3 py-2 bg-tech-darker border border-tech-border rounded-lg text-white text-sm placeholder-gray-500 focus:border-novice-primary focus:outline-none"
                            />
                        </div>
                    </div>
                    <div class="max-h-48 overflow-y-auto">
                        <button 
                            v-for="option in filteredStorageOptions"
                            :key="option.value"
                            @click="selectFilter('storage', option.value)"
                            :class="[
                                'w-full flex items-center gap-3 px-4 py-2.5 text-sm text-left transition-all',
                                localFilters.storage === option.value 
                                    ? 'bg-novice-primary/20 text-novice-primary' 
                                    : 'text-white hover:bg-tech-darker'
                            ]"
                        >
                            <div>
                                <div>{{ option.label }}</div>
                                <div class="text-xs text-gray-500">{{ option.description }}</div>
                            </div>
                            <CheckIcon v-if="localFilters.storage === option.value" class="w-4 h-4 ml-auto" />
                        </button>
                    </div>
                </div>
            </div>

            <!-- Budget -->
            <div class="flex items-center gap-2">
                <CurrencyEuroIcon class="w-4 h-4 text-novice-primary" />
                <span class="text-white text-sm">Budget max</span>
                <input 
                    type="number" 
                    :value="localFilters.budget_max"
                    @change="updateFilter('budget_max', $event.target.value)"
                    placeholder="Ex: 1500"
                    class="w-28 px-3 py-2 rounded-lg text-sm bg-tech-card text-white placeholder-gray-500
                           border border-tech-border focus:border-novice-primary focus:outline-none text-center"
                />
                <span class="text-gray-400 text-sm">€</span>
            </div>

            <!-- Bouton reset -->
            <button 
                v-if="hasActiveFilters"
                @click="resetFilters"
                class="flex items-center gap-1 px-3 py-2 text-sm text-gray-400 hover:text-white transition-all"
            >
                <XMarkIcon class="w-4 h-4" />
                Réinitialiser
            </button>
        </div>
    </div>
</template>

<script setup>
import { ref, computed, watch, onMounted, onUnmounted } from 'vue';
import { 
    TagIcon, 
    CurrencyEuroIcon,
    ComputerDesktopIcon,
    BuildingOfficeIcon,
    SparklesIcon,
    Squares2X2Icon,
    ChevronDownIcon,
    MagnifyingGlassIcon,
    CheckIcon,
    XMarkIcon,
    CircleStackIcon
} from '@heroicons/vue/24/outline';

const props = defineProps({
    filters: Object,
    brands: Array,
});

const emit = defineEmits(['update:filters']);

const localFilters = ref({ ...props.filters });
const openDropdown = ref(null);
const searchUsage = ref('');
const searchBrand = ref('');
const searchStorage = ref('');

// Refs pour fermer les dropdowns au clic extérieur
const usageRef = ref(null);
const brandRef = ref(null);
const storageRef = ref(null);

// Options
const usageOptions = [
    { value: 'all', label: 'Tous les usages', icon: Squares2X2Icon },
    { value: 'gaming', label: 'Gaming', icon: ComputerDesktopIcon },
    { value: 'bureautique', label: 'Bureautique', icon: BuildingOfficeIcon },
    { value: 'creatif', label: 'Créatif', icon: SparklesIcon },
];

const brandOptions = ['Apple', 'ASUS', 'HP', 'Lenovo', 'Dell', 'MSI', 'Acer', 'Samsung'];

const storageOptions = [
    { value: '', label: 'Tous', description: 'Toutes capacités' },
    { value: 'standard', label: 'Standard', description: '256 - 512 Go' },
    { value: 'confort', label: 'Confort', description: '1 To' },
    { value: 'large', label: 'Large', description: '2 To et plus' },
];

// Computed - Options filtrées
const filteredUsageOptions = computed(() => {
    if (!searchUsage.value) return usageOptions;
    return usageOptions.filter(o => 
        o.label.toLowerCase().includes(searchUsage.value.toLowerCase())
    );
});

const filteredBrandOptions = computed(() => {
    if (!searchBrand.value) return brandOptions;
    return brandOptions.filter(b => 
        b.toLowerCase().includes(searchBrand.value.toLowerCase())
    );
});

const filteredStorageOptions = computed(() => {
    if (!searchStorage.value) return storageOptions;
    return storageOptions.filter(o => 
        o.label.toLowerCase().includes(searchStorage.value.toLowerCase()) ||
        o.description.toLowerCase().includes(searchStorage.value.toLowerCase())
    );
});

const hasActiveFilters = computed(() => {
    return localFilters.value.usage !== 'all' || 
           localFilters.value.brand || 
           localFilters.value.storage ||
           localFilters.value.budget_max;
});

// Méthodes
const getUsageLabel = (value) => {
    if (!value || value === 'all') return 'Usage';
    const option = usageOptions.find(o => o.value === value);
    return option ? option.label : 'Usage';
};

const getStorageLabel = (value) => {
    if (!value) return 'Stockage';
    const option = storageOptions.find(o => o.value === value);
    return option ? option.label : 'Stockage';
};

const toggleDropdown = (dropdown) => {
    if (openDropdown.value === dropdown) {
        openDropdown.value = null;
    } else {
        openDropdown.value = dropdown;
        // Reset search
        searchUsage.value = '';
        searchBrand.value = '';
        searchStorage.value = '';
    }
};

const selectFilter = (key, value) => {
    localFilters.value[key] = value;
    openDropdown.value = null;
    emit('update:filters', { ...localFilters.value });
};

const selectCustomBrand = () => {
    if (searchBrand.value.trim()) {
        selectFilter('brand', searchBrand.value.trim());
    }
};

const updateFilter = (key, value) => {
    localFilters.value[key] = value;
    emit('update:filters', { ...localFilters.value });
};

const resetFilters = () => {
    localFilters.value = {
        usage: 'all',
        brand: '',
        storage: '',
        budget_max: null,
        budget_min: null,
    };
    emit('update:filters', { ...localFilters.value });
};

// Fermer dropdown au clic extérieur
const handleClickOutside = (event) => {
    const refs = [usageRef.value, brandRef.value, storageRef.value];
    const clickedInside = refs.some(ref => ref && ref.contains(event.target));
    if (!clickedInside) {
        openDropdown.value = null;
    }
};

onMounted(() => {
    document.addEventListener('click', handleClickOutside);
});

onUnmounted(() => {
    document.removeEventListener('click', handleClickOutside);
});

watch(() => props.filters, (newFilters) => {
    localFilters.value = { ...newFilters };
}, { deep: true });
</script>