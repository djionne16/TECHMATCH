<template>
    <div class="min-h-screen bg-tech-dark">
        <!-- Header -->
        <header class="sticky top-0 z-50 bg-tech-dark/95 backdrop-blur-md border-b border-tech-border">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between h-16">
                    <!-- Logo -->
                    <Link href="/" class="flex items-center gap-2">
                        <span class="text-2xl font-bold font-display text-white">
                            Tech<span class="text-novice-primary">Match</span>
                        </span>
                    </Link>

                    <!-- Navigation principale -->
                    <nav class="hidden md:flex items-center gap-8">
                        <Link 
                            href="/" 
                            :class="[
                                'nav-link',
                                isActive('/') && 'nav-link-active'
                            ]"
                        >
                            Accueil
                        </Link>
                        <Link 
                            href="/novice" 
                            :class="[
                                'nav-link',
                                isActive('/novice') && 'nav-link-active'
                            ]"
                        >
                            Novice
                        </Link>
                        <Link 
                            href="/expert" 
                            :class="[
                                'nav-link',
                                isActive('/expert') && 'nav-link-active'
                            ]"
                        >
                            Expert
                        </Link>
                    </nav>

                    <!-- Actions -->
                    <div class="flex items-center gap-4">
                       

                       
                        <!-- Menu mobile -->
                        <button 
                            @click="showMobileMenu = !showMobileMenu"
                            class="md:hidden p-2 text-gray-400 hover:text-white"
                        >
                            <Bars3Icon class="w-6 h-6" />
                        </button>
                    </div>
                </div>
            </div>

            <!-- Menu mobile -->
            <div 
                v-if="showMobileMenu"
                class="md:hidden bg-tech-card border-t border-tech-border"
            >
                <div class="px-4 py-4 space-y-2">
                    <Link 
                        href="/" 
                        class="block px-4 py-2 rounded-lg hover:bg-tech-darker"
                        @click="showMobileMenu = false"
                    >
                        Accueil
                    </Link>
                    <Link 
                        href="/novice" 
                        class="block px-4 py-2 rounded-lg hover:bg-tech-darker"
                        @click="showMobileMenu = false"
                    >
                        Novice
                    </Link>
                    <Link 
                        href="/expert" 
                        class="block px-4 py-2 rounded-lg hover:bg-tech-darker"
                        @click="showMobileMenu = false"
                    >
                        Expert
                    </Link>
                </div>
            </div>
        </header>

        <!-- Contenu principal -->
        <main>
            <slot />
        </main>

        <!-- Footer -->
        <footer class="bg-tech-darker border-t border-tech-border mt-20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                    <!-- Logo et description -->
                    <div class="col-span-1 md:col-span-2">
                        <span class="text-2xl font-bold font-display text-white">
                            Tech<span class="text-novice-primary">Match</span>
                        </span>
                        <p class="mt-4 text-gray-400 max-w-md">
                            Trouvez l'ordinateur parfait pour vos besoins. 
                            Deux méthodes, un seul objectif : la machine de vos rêves.
                        </p>
                    </div>

                    <!-- Liens rapides -->
                    <div>
                        <h4 class="font-semibold text-white mb-4">Navigation</h4>
                        <ul class="space-y-2">
                            <li><Link href="/" class="text-gray-400 hover:text-white">Accueil</Link></li>
                            <li><Link href="/novice" class="text-gray-400 hover:text-white">Mode Novice</Link></li>
                            <li><Link href="/expert" class="text-gray-400 hover:text-white">Mode Expert</Link></li>
                        </ul>
                    </div>

                    <!-- Contact -->
                    
                </div>

                <div class="mt-12 pt-8 border-t border-tech-border text-center text-gray-500">
                    <p>&copy; {{ new Date().getFullYear() }} TechMatch. Projet universitaire.</p>
                </div>
            </div>
        </footer>
    </div>
</template>

<script setup>
import { ref, computed } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import { 
    MagnifyingGlassIcon, 
    ShoppingCartIcon, 
    UserIcon,
    Bars3Icon 
} from '@heroicons/vue/24/outline';

// État local
const showSearch = ref(false);
const showMobileMenu = ref(false);

// Panier (sera connecté au store plus tard)
const cartCount = ref(0);

// Vérifier si une route est active
const isActive = (path) => {
    const currentPath = usePage().url;
    if (path === '/') {
        return currentPath === '/';
    }
    return currentPath.startsWith(path);
};

// Raccourci clavier pour la recherche
const handleKeydown = (e) => {
    if (e.key === 'Escape') {
        showSearch.value = false;
    }
    if ((e.metaKey || e.ctrlKey) && e.key === 'k') {
        e.preventDefault();
        showSearch.value = true;
    }
};

// Écouter les raccourcis clavier
if (typeof window !== 'undefined') {
    window.addEventListener('keydown', handleKeydown);
}
</script>
