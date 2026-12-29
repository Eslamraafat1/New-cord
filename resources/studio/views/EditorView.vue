<script setup>
import { computed, nextTick, onMounted, onUnmounted, ref, watch } from 'vue';
import { api, kindLabel, localeName, pathLabel, toast, tr } from '../api';
import TextPanel from '../components/TextPanel.vue';

const props = defineProps({ start: String });
const pages = ref([]);
const path = ref(props.start.replace(/^\//, ''));
const page = ref(null);
const ids = ref([]);
const current = ref(null);
const editing = ref(true);
const search = ref('');
const hidden = ref(false);
const picking = ref(false);
const pageSearch = ref('');
const device = ref('desktop');
const frame = ref(null);
const stage = ref(null);
const room = ref({ w: 1000, h: 700 });
const loading = ref(true);
let scrollBack = null;

const widths = { desktop: 1440, tablet: 820, mobile: 390 };
const scale = computed(() => Math.min(1, room.value.w / widths[device.value]));
const frameStyle = computed(() => ({
    width: `${widths[device.value]}px`,
    height: `${room.value.h / scale.value}px`,
    transform: `scale(${scale.value})`,
}));
const url = (p) => `/${p.split('/').map(encodeURIComponent).join('/')}?__studio=1`;
const info = computed(() => pages.value.find((p) => p.path === path.value));
const locale = computed(() => page.value?.locale ?? (/^ar(\/|$)/.test(path.value) ? 'ar' : 'en'));
const foundPages = computed(() => {
    const q = pageSearch.value.trim().toLowerCase();
    return pages.value.filter((p) => p.locale === locale.value && (!q || `${p.title} ${p.path}`.toLowerCase().includes(q))).slice(0, 80);
});
// Search-engine data, labels for screen readers, image descriptions and so on.
const isHidden = (t) => !t.kind.startsWith('text:') || t.kind === 'text:title';
const foundTexts = computed(() => {
    const q = search.value.trim().toLowerCase();
    return (page.value?.texts ?? []).filter((t) => isHidden(t) === hidden.value && (!q || t.text.toLowerCase().includes(q)));
});
const chosen = computed(() => ids.value.map((id) => page.value.texts[id]).filter(Boolean));
const target = computed(() => current.value && { locale: page.value.locale, original: current.value.original, path: page.value.path, nth: current.value.nth });

const tell = (type, data = {}) => frame.value?.contentWindow?.postMessage({ studio: true, type, ...data }, location.origin);
function open(p) {
    picking.value = false;
    ids.value = [];
    current.value = null;
    scrollBack = null;
    loading.value = true;
    path.value = p;
    frame.value.contentWindow.location.replace(url(p));
}
function choose(list, text) {
    ids.value = list;
    current.value = text;
}
function fromList(text) {
    choose([text.id], text);
    tell('show', { id: text.id, scroll: true });
}
function onMessage(e) {
    if (e.origin !== location.origin || e.source !== frame.value?.contentWindow || !e.data?.studio) return;
    if (e.data.type === 'ready') {
        const keep = current.value;
        page.value = e.data.page;
        path.value = e.data.page.path;
        loading.value = false;
        history.replaceState(null, '', `#/editor?${encodeURIComponent('/' + path.value)}`);
        tell('mode', { editing: editing.value });
        if (scrollBack !== null) {
            const y = scrollBack;
            scrollBack = null;
            const same = keep && page.value.texts.find((t) => t.hash === keep.hash && t.nth === keep.nth && t.kind === keep.kind);
            if (same) choose([same.id], same);
            setTimeout(() => {
                tell('scroll', { y });
                if (same) tell('show', { id: same.id });
            }, 400);
        } else {
            choose([], null);
        }
    } else if (e.data.type === 'pick') {
        const texts = e.data.ids.map((id) => page.value.texts[id]);
        // What the visitor reads comes before hidden labels on the same element.
        texts.sort((a, b) => b.kind.startsWith('text:') - a.kind.startsWith('text:'));
        choose(texts.map((t) => t.id), texts[0]);
    }
}
function saved() {
    scrollBack = frame.value.contentWindow.scrollY;
    loading.value = true;
    frame.value.contentWindow.location.reload();
}
watch(editing, (v) => tell('mode', { editing: v }));

const measure = new ResizeObserver(([entry]) => (room.value = { w: entry.contentRect.width, h: entry.contentRect.height }));
onMounted(async () => {
    addEventListener('message', onMessage);
    measure.observe(stage.value);
    frame.value.src = url(path.value);
    try {
        pages.value = (await api('pages')).pages;
    } catch (e) {
        toast(e.message, true);
    }
});
onUnmounted(() => {
    removeEventListener('message', onMessage);
    measure.disconnect();
});
const togglePages = async () => {
    picking.value = !picking.value;
    await nextTick();
    document.getElementById('page-search')?.focus();
};
</script>

<template>
    <div class="editor">
        <section class="canvas" :aria-label="tr('Page preview')">
            <div class="bar">
                <div class="pages">
                    <button type="button" :aria-expanded="picking" @click="togglePages">
                        <span class="ellipsis" dir="auto">{{ info?.title || pathLabel(path) }}</span> ▾
                    </button>
                    <div v-if="picking" class="menu" @keydown.esc="picking = false">
                        <input id="page-search" v-model="pageSearch" type="search" :placeholder="tr('Find a page')" :aria-label="tr('Find a page')">
                        <ul>
                            <li v-for="p in foundPages" :key="p.path">
                                <button type="button" @click="open(p.path)"><b dir="auto">{{ p.title }}</b><small dir="ltr">/{{ p.path }}</small></button>
                            </li>
                        </ul>
                        <p v-if="!foundPages.length" class="muted">{{ tr('No page with that name.') }}</p>
                    </div>
                </div>
                <button v-if="info?.pair != null" type="button" @click="open(info.pair)">{{ locale === 'ar' ? 'English' : tr('Arabic') }}</button>
                <div class="group" role="group" :aria-label="tr('Preview mode')">
                    <button type="button" :aria-pressed="editing" @click="editing = true">{{ tr('Edit') }}</button>
                    <button type="button" :aria-pressed="!editing" @click="editing = false">{{ tr('Browse') }}</button>
                </div>
                <div class="group" role="group" :aria-label="tr('Screen size')">
                    <button v-for="[key, name] in [['desktop', tr('Desktop')], ['tablet', tr('Tablet')], ['mobile', tr('Phone')]]" :key="key" type="button" :aria-pressed="device === key" @click="device = key">{{ name }}</button>
                </div>
            </div>
            <div ref="stage" class="stage" :class="{ loading }">
                <div class="fit" :style="{ width: `${widths[device] * scale}px` }">
                    <iframe ref="frame" :title="tr('Page')" :style="frameStyle"></iframe>
                </div>
            </div>
        </section>

        <aside :aria-label="tr('Selected text')">
            <template v-if="current">
                <div class="aside-head">
                    <button type="button" class="quiet" @click="choose([], null)">{{ tr('← All page texts') }}</button>
                    <span class="muted">{{ kindLabel(current.kind) }}</span>
                </div>
                <div v-if="chosen.length > 1" class="parts">
                    <button v-for="t in chosen" :key="t.id" type="button" :aria-pressed="t.id === current.id" @click="current = t"><span class="ellipsis" dir="auto">{{ t.text }}</span></button>
                </div>
                <TextPanel :target="target" @saved="saved" />
            </template>
            <template v-else>
                <div class="aside-head">
                    <h1>{{ tr('Page texts') }}</h1>
                    <span class="muted">{{ localeName[locale] }} · {{ foundTexts.length }}</span>
                </div>
                <p class="hint">{{ tr('Click any word on the page, or pick it here.') }}</p>
                <div class="group tabs" role="group" :aria-label="tr('Kind of texts')">
                    <button type="button" :aria-pressed="!hidden" @click="hidden = false">{{ tr('Visible on page') }}</button>
                    <button type="button" :aria-pressed="hidden" @click="hidden = true">{{ tr('Google and hidden') }}</button>
                </div>
                <input v-model="search" type="search" :placeholder="tr('Search this page')" :aria-label="tr('Search this page')">
                <ul class="list">
                    <li v-for="t in foundTexts" :key="t.id">
                        <button type="button" @click="fromList(t)">
                            <span class="clamp" dir="auto">{{ t.text }}</span>
                            <small>{{ kindLabel(t.kind) }}<b v-if="t.text !== t.original"> · {{ tr('Edited') }}</b></small>
                        </button>
                    </li>
                </ul>
            </template>
        </aside>
    </div>
</template>
