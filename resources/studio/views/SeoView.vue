<script setup>
import { computed, reactive, ref } from 'vue';
import { api, lang, localeName, toast, tr } from '../api';

const LIMITS = { title: 60, description: 160 }; // what Google usually shows before cutting
const groups = [['main', 'Main pages'], ['services', 'Services'], ['portfolio', 'Portfolio'], ['news', 'Our news'], ['marketing', 'Marketing news'], ['cases', 'Case studies'], ['categories', 'Portfolio categories']];
const locales = lang === 'ar' ? ['ar', 'en'] : ['en', 'ar'];
const fields = ['title', 'description'];

const pages = ref(null);
const group = ref('main');
const search = ref('');
const onlyIssues = ref(false);
const openKey = ref(null);
const forms = reactive({}); // what is being typed, kept while moving between pages
const undo = reactive({});
const contents = reactive({});
const saving = ref(false);
const error = ref('');

const key = (text) => text.trim().toLowerCase();
const repeated = computed(() => {
    const seen = {};
    for (const p of pages.value ?? []) {
        for (const l of p.published ? locales : []) (seen[`${l}|${key(p[l].title)}`] ??= []).push(p.key);
    }
    return seen;
});
// Wording left over from the form itself, such as "clients Meta" or "Our news Meta title (EN):".
const leftover = (text) => /meta (title|description)|\bmeta$|^default /i.test(text.trim());
function issues(page, l) {
    const { title, description } = page[l];
    const found = [];
    if (!title) found.push(tr('No title'));
    else if (leftover(title)) found.push(tr('Placeholder title'));
    else if ((repeated.value[`${l}|${key(title)}`]?.length ?? 0) > 1) found.push(tr('Same title as another page'));
    if (title.length > LIMITS.title + 10) found.push(tr('Long title'));
    if (!description) found.push(tr('No description'));
    else if (leftover(description)) found.push(tr('Placeholder description'));
    return found;
}
const checked = computed(() => (pages.value ?? []).map((page) => ({ page, issues: Object.fromEntries(locales.map((l) => [l, issues(page, l)])) })));
const needsWork = (row) => locales.some((l) => row.issues[l].length);
const count = (g) => checked.value.filter((r) => r.page.group === g && (!onlyIssues.value || needsWork(r))).length;
const problems = computed(() => checked.value.filter(needsWork).length);
const nameOf = (page) => (page.name ? tr(page.name) : page[locales[0]].name || page[locales[1]].name);
const rows = computed(() => {
    const q = key(search.value);
    return checked.value.filter((r) => {
        if (onlyIssues.value && !needsWork(r)) return false;
        // A search looks everywhere, not only in the open tab.
        if (!q) return r.page.group === group.value;
        return [nameOf(r.page), ...locales.flatMap((l) => [r.page[l].name, r.page[l].title, r.page[l].path])].some((t) => t?.toLowerCase().includes(q));
    });
});

async function load() {
    try {
        pages.value = (await api('seo')).pages;
    } catch (e) {
        toast(e.message, true);
    }
}
load();

const copy = (page) => Object.fromEntries(locales.map((l) => [l, { title: page[l].title, description: page[l].description }]));
async function toggle(page) {
    error.value = '';
    openKey.value = openKey.value === page.key ? null : page.key;
    forms[page.key] ??= copy(page);
    if (openKey.value && !contents[page.key]) {
        try {
            contents[page.key] = (await api(`seo/page?key=${encodeURIComponent(page.key)}`)).page;
        } catch (e) {
            toast(e.message, true);
        }
    }
}
const changes = (page) => {
    const form = forms[page.key];
    const sides = {};
    for (const l of form ? locales : []) {
        for (const f of fields) if (form[l][f].trim() !== page[l][f].trim()) (sides[l] ??= {})[f] = form[l][f].trim();
    }
    return sides;
};
const isDirty = (page) => Object.keys(changes(page)).length > 0;

async function send(page, sides, message) {
    saving.value = true;
    error.value = '';
    try {
        const before = copy(page);
        const saved = (await api('seo/save', { key: page.key, sides })).page;
        // Undo puts back exactly the fields that were touched.
        undo[page.key] = Object.fromEntries(Object.entries(sides).map(([l, v]) => [l, Object.fromEntries(Object.keys(v).map((f) => [f, before[l][f]]))]));
        Object.assign(page, saved);
        forms[page.key] = copy(saved);
        toast(message);
    } catch (e) {
        error.value = e.message;
    } finally {
        saving.value = false;
    }
}
const save = (page) => send(page, changes(page), tr('Saved. It is live on the site.'));
async function takeBack(page) {
    await send(page, undo[page.key], tr('Previous wording is back.'));
    if (!error.value) delete undo[page.key];
}
const reset = (page) => send(page, Object.fromEntries(locales.filter((l) => page[l].edited).map((l) => [l, { title: null, description: null }])), tr('Original text restored'));

const address = (path) => `/${path.split('/').map(encodeURIComponent).join('/')}`;
const crumbs = (path) => ['corddigital.com', ...path.split('/').filter(Boolean)].join(' › ');
const state = (text, field) => (!text.trim() ? 'bad' : text.trim().length > LIMITS[field] ? 'warn' : 'good');
</script>

<template>
    <div class="page seo">
        <p class="lead">{{ tr('The title and description Google shows for every page. Pick a page, write, save.') }}</p>
        <div class="seo-tools">
            <input v-model="search" type="search" :placeholder="tr('Find a page, service or article')" :aria-label="tr('Find a page, service or article')">
            <button type="button" :aria-pressed="onlyIssues" class="toggle" @click="onlyIssues = !onlyIssues">{{ tr('Needs attention') }} <span class="count">{{ problems }}</span></button>
        </div>
        <div v-if="!search" class="group seo-tabs" role="group" :aria-label="tr('Kind of page')">
            <button v-for="[id, name] in groups" :key="id" type="button" :aria-pressed="group === id" @click="group = id">{{ tr(name) }} <small>{{ pages ? count(id) : '' }}</small></button>
        </div>
        <p v-if="!pages" class="muted" role="status">{{ tr('Loading…') }}</p>
        <p v-else-if="!rows.length" class="empty">{{ onlyIssues && !search ? tr('Nothing to fix here.') : tr('No page matches. Try a shorter word.') }}</p>
        <ul v-else class="rows">
            <li v-for="{ page, issues: found } in rows" :key="page.key" :class="{ open: openKey === page.key }">
                <button type="button" class="seo-row" :aria-expanded="openKey === page.key" @click="toggle(page)">
                    <span class="seo-name">
                        <img v-if="page.image" :src="page.image" alt="" loading="lazy" width="52" height="40">
                        <span><b class="clamp" dir="auto">{{ nameOf(page) }}</b>
                            <span v-if="!page.published" class="chip">{{ tr('Not published') }}</span>
                            <span v-if="isDirty(page)" class="chip draft">{{ tr('Not saved') }}</span></span>
                    </span>
                    <span v-for="l in locales" :key="l" class="seo-now">
                        <small>{{ localeName[l] }}</small>
                        <span class="clamp" :dir="l === 'ar' ? 'rtl' : 'ltr'" :lang="l">{{ page[l].title || '—' }}</span>
                        <span v-for="i in found[l]" :key="i" class="chip draft">{{ i }}</span>
                    </span>
                </button>
                <form v-if="openKey === page.key" class="drawer" @submit.prevent="save(page)">
                    <div class="seo-sides">
                        <div v-for="l in locales" :key="l" class="side">
                            <h2>{{ localeName[l] }}</h2>
                            <div class="google" :dir="l === 'ar' ? 'rtl' : 'ltr'" :lang="l">
                                <span class="google-url" dir="ltr">{{ crumbs(page[l].path) }}</span>
                                <span class="google-title">{{ forms[page.key][l].title || tr('No title') }}</span>
                                <span class="google-text">{{ forms[page.key][l].description || tr('No description') }}</span>
                            </div>
                            <template v-for="f in fields" :key="f">
                                <div class="side-head">
                                    <label :for="`seo-${l}-${f}`">{{ f === 'title' ? tr('Meta title') : tr('Meta description') }}</label>
                                    <span class="meter" :class="state(forms[page.key][l][f], f)">{{ forms[page.key][l][f].trim().length }} / {{ LIMITS[f] }}</span>
                                </div>
                                <textarea :id="`seo-${l}-${f}`" v-model="forms[page.key][l][f]" :dir="l === 'ar' ? 'rtl' : 'ltr'" :lang="l" :rows="f === 'title' ? 2 : 4" :maxlength="f === 'title' ? 150 : page.group === 'portfolio' ? 191 : 320"></textarea>
                            </template>
                            <div v-if="page[l].name" class="seo-content">
                                <small>{{ tr('Page content') }}</small>
                                <b :dir="l === 'ar' ? 'rtl' : 'ltr'" :lang="l">{{ page[l].name }}</b>
                                <p v-if="contents[page.key]?.[l].excerpt" :dir="l === 'ar' ? 'rtl' : 'ltr'" :lang="l">{{ contents[page.key][l].excerpt }}</p>
                                <button v-if="page[l].name.trim() !== forms[page.key][l].title.trim()" type="button" class="quiet" @click="forms[page.key][l].title = page[l].name.trim()">{{ tr('Use this name as the title') }}</button>
                            </div>
                            <a v-if="page.published" :href="address(page[l].path)" target="_blank" rel="noopener">{{ tr('View the page') }}</a>
                        </div>
                    </div>
                    <p v-if="error" class="warn" role="alert">{{ error }}</p>
                    <div class="actions">
                        <button class="primary" :disabled="saving || !isDirty(page)">{{ tr('Save') }}</button>
                        <button v-if="undo[page.key]" type="button" :disabled="saving" @click="takeBack(page)">{{ tr('Undo') }}</button>
                        <button v-if="locales.some((l) => page[l].edited)" type="button" class="quiet" :disabled="saving" @click="reset(page)">{{ tr('Restore original') }}</button>
                        <a v-if="page.edit" class="button" :href="page.edit">{{ tr('Edit the content') }}</a>
                    </div>
                </form>
            </li>
        </ul>
    </div>
</template>
