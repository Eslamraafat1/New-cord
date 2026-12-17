import { createApp } from 'vue';
import DepuzzleGame from './components/DepuzzleGame.vue';

const mount = document.getElementById('depuzzle-app');
if (mount) {
    const parseJson = (raw) => {
        try { return raw ? JSON.parse(raw) : null; } catch { return null; }
    };

    const translations = parseJson(mount.dataset.translations) || {};
    const initialState = parseJson(mount.dataset.initialState);
    const locale = document.querySelector('meta[name="depuzzle-locale"]')?.content || 'en';

    const app = createApp(DepuzzleGame, { translations, locale, initialState });
    app.mount('#depuzzle-app');
}
