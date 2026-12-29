<script setup>
import { onMounted, onUnmounted, ref } from 'vue';
import { api, store, toast } from './api';
import EditorView from './views/EditorView.vue';
import SeoView from './views/SeoView.vue';
import TextsView from './views/TextsView.vue';
import ChangesView from './views/ChangesView.vue';

const views = { editor: EditorView, seo: SeoView, texts: TextsView, changes: ChangesView };
const read = () => {
    const [name, path] = decodeURIComponent(location.hash.slice(2)).split('?');
    return { name: views[name] ? name : 'editor', path: path ?? '' };
};
const route = ref(read());
const sync = () => (route.value = read());
onMounted(() => {
    addEventListener('hashchange', sync);
    api('changes').catch((e) => toast(e.message, true));
});
onUnmounted(() => removeEventListener('hashchange', sync));
</script>

<template>
    <main>
        <component :is="views[route.name]" :start="route.path" />
    </main>
    <p v-if="store.toast" class="st-toast" :class="{ bad: store.toast.bad }" role="status">{{ store.toast.message }}</p>
</template>
