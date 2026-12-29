// The studio is built on its own so the public site's bundle never changes with it.
import { defineConfig } from 'vite';
import vue from '@vitejs/plugin-vue';

export default defineConfig({
    plugins: [vue()],
    base: '/studio-build/',
    publicDir: false,
    build: {
        outDir: 'public/studio-build',
        emptyOutDir: true,
        manifest: true,
        rollupOptions: { input: 'resources/studio/main.js' },
    },
});
