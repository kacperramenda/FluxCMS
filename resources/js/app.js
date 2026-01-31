import "../css/app.css"; // Importujemy Tailwind v4
import "./bootstrap"; // Import axios configuration

import { createApp, h } from "vue";
import { createInertiaApp } from "@inertiajs/vue3";
import { resolvePageComponent } from "laravel-vite-plugin/inertia-helpers";

// Global components can be registered here
import Hero from "./Components/PageBlocks/Hero.vue";

createInertiaApp({
    title: (title) => `${title} - fluxCMS`,

    resolve: (name) =>
        resolvePageComponent(
            `./Pages/${name}.vue`,
            import.meta.glob("./Pages/**/*.vue"),
        ),

    setup({ el, App, props, plugin }) {
        const app = createApp({ render: () => h(App, props) });

        app.use(plugin);
        app.component("hero", Hero);

        return app.mount(el);
    },

    progress: {
        color: "#4f46e5",
        showSpinner: true,
    },
});
