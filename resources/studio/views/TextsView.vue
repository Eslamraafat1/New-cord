<script setup>
import { reactive, ref, watch } from 'vue';
import { api, lang, toast, tr } from '../api';
import TextPanel from '../components/TextPanel.vue';

const filter = reactive({ q: '', source: 'interface', state: '' });
const page = ref(1);
const data = ref(null);
const open = ref(null);
const loading = ref(false);
let turn = 0;

async function load() {
    const mine = ++turn;
    loading.value = true;
    try {
        const query = new URLSearchParams({ ...filter, page: page.value });
        const result = await api(`texts?${query}`);
        if (mine === turn) data.value = result;
    } catch (e) {
        toast(e.message, true);
    } finally {
        if (mine === turn) loading.value = false;
    }
}
let wait;
watch(filter, () => {
    clearTimeout(wait);
    wait = setTimeout(() => {
        page.value = 1;
        open.value = null;
        load();
    }, 300);
});
const turnTo = (p) => {
    page.value = p;
    open.value = null;
    load();
    scrollTo(0, 0);
};
load();

const shown = (text) => {
    const o = text?.overrides.find((x) => x.path === null) ?? null;
    return o && o.original === text.original ? o.draft ?? o.published : text?.original;
};
const toggle = (row) => (open.value = open.value?.id === row.text.id ? null : { id: row.text.id, target: { locale: row.text.locale, original: row.text.original } });
</script>

<template>
    <div class="page">
        <p class="lead">{{ tr('English and Arabic side by side. A change here shows on every page that has the text.') }}</p>
        <div class="filters">
            <input v-model="filter.q" type="search" :placeholder="tr('Type any English or Arabic word')" :aria-label="tr('Search all texts')">
            <select v-model="filter.source" :aria-label="tr('Kind of text')">
                <option value="interface">{{ tr('Fixed design texts') }}</option>
                <option value="db">{{ tr('Content (articles, news and more)') }}</option>
                <option value="all">{{ tr('All') }}</option>
            </select>
            <select v-model="filter.state" :aria-label="tr('Text status')">
                <option value="">{{ tr('Any status') }}</option>
                <option value="edited">{{ tr('Edited') }}</option>
                <option value="draft">{{ tr('Drafts') }}</option>
            </select>
        </div>
        <p class="muted" role="status">{{ data ? tr(data.total === 1 ? '1 text' : '{n} texts', { n: data.total.toLocaleString(lang === 'ar' ? 'ar-EG' : 'en') }) : tr('Loading…') }}</p>
        <ul class="rows" :class="{ loading }">
            <li v-for="row in data?.rows" :key="row.text.id" :class="{ open: open?.id === row.text.id }">
                <button type="button" class="text-row" :aria-expanded="open?.id === row.text.id" @click="toggle(row)">
                    <span class="clamp" dir="auto" lang="ar">{{ shown(row.text) }}</span>
                    <span class="clamp en" dir="auto" lang="en">{{ row.pair ? shown(row.pair) : '—' }}</span>
                    <small>{{ tr(row.text.pages === 1 ? '1 page' : '{n} pages', { n: row.text.pages }) }}</small>
                </button>
                <div v-if="open?.id === row.text.id" class="drawer">
                    <TextPanel :target="open.target" @saved="load" />
                    <a v-if="row.text.sample != null" :href="`#/editor?${encodeURIComponent('/' + row.text.sample)}`">{{ tr('See it on the page') }}</a>
                </div>
            </li>
        </ul>
        <p v-if="data && !data.total" class="empty">{{ tr('No texts match. Try a shorter word, or choose “All” as the kind of text.') }}</p>
        <nav v-if="data?.last_page > 1" class="pager" :aria-label="tr('Pages')">
            <button type="button" :disabled="page === 1" @click="turnTo(page - 1)">{{ tr('Previous') }}</button>
            <span>{{ tr('{a} of {b}', { a: page, b: data.last_page }) }}</span>
            <button type="button" :disabled="page === data.last_page" @click="turnTo(page + 1)">{{ tr('Next') }}</button>
        </nav>
    </div>
</template>
