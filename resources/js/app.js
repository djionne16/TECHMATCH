import { createApp, h } from 'vue';
import { createInertiaApp } from '@inertiajs/vue3';
import { createPinia } from 'pinia';

// Styles
import '../css/app.css';

// Créer l'application Inertia
createInertiaApp({
    title: (title) => title ? `${title} - TechMatch` : 'TechMatch',
    
    resolve: (name) => {
        const pages = import.meta.glob('./Pages/**/*.vue', { eager: true });
        return pages[`./Pages/${name}.vue`];
    },
    
    setup({ el, App, props, plugin }) {
        const pinia = createPinia();
        
        createApp({ render: () => h(App, props) })
            .use(plugin)
            .use(pinia)
            .mount(el);
    },
    
    progress: {
        color: '#00D4FF',
        showSpinner: true,
    },
});
