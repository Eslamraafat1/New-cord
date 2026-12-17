import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import vue from '@vitejs/plugin-vue';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/sass/app.scss',
                'resources/js/app.js',
                'resources/js/depuzzle/app.js',
            ],
            refresh: true,
        }),
        vue({
            template: {
                transformAssetUrls: {
                    base: true,
                    includeAbsolute: false,
                },
            },
        }),
    ],
    resolve: {
        alias: {
            vue: 'vue/dist/vue.esm-bundler.js',
        },
    },
    build: {
        rollupOptions: {
            output: {
                manualChunks(id) {
                    if (!id.includes('node_modules')) return;
                    if (id.includes('/node_modules/three/')) return 'three-vendor';
                    if (id.includes('/node_modules/gsap/')) return 'gsap-vendor';
                    if (id.includes('/node_modules/animejs/')) return 'anime-vendor';
                    if (id.includes('/node_modules/lenis/')) return 'lenis-vendor';
                    if (id.includes('/node_modules/split-type/')) return 'split-type-vendor';
                    if (id.includes('/node_modules/vanilla-tilt/')) return 'tilt-vendor';
                    if (id.includes('/node_modules/motion/')) return 'motion-vendor';
                    if (id.includes('/node_modules/vue/')) return 'vue-vendor';
                },
            },
        },
    },
});

