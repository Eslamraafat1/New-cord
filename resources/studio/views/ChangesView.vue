<script setup>
import { computed, ref } from 'vue';
import { api, localeName, pathLabel, toast, tr, when } from '../api';

const changes = ref(null);
const history = ref([]);
const busy = ref(false);
const asking = ref(null);
const q = ref('');
const plain = (text) => (text ?? '').toLowerCase().replace(/[أإآ]/g, 'ا').replace(/ة/g, 'ه').replace(/ى/g, 'ي');
const match = (...texts) => plain(q.value).split(/\s+/).every((word) => plain(texts.join(' ')).includes(word));
const found = computed(() => (changes.value ?? []).filter((c) => match(c.original, c.published, c.draft, c.user, place(c))));
const drafts = computed(() => found.value.filter((c) => c.draft !== null));
const live = computed(() => found.value.filter((c) => c.draft === null));
const past = computed(() => history.value.filter((h) => match(h.before, h.after, h.user, actions[h.action])));

async function load() {
    try {
        const [a, b] = await Promise.all([api('changes'), api('history')]);
        changes.value = a.changes;
        history.value = b.history;
    } catch (e) {
        toast(e.message, true);
    }
}
async function act(path, body, message) {
    busy.value = true;
    try {
        await api(path, body);
        toast(message);
        asking.value = null;
        await load();
    } catch (e) {
        toast(e.message, true);
    } finally {
        busy.value = false;
    }
}
load();
const place = (c) => (c.path === null ? tr('Whole site') : pathLabel(c.path) + (c.nth ? ' · ' + tr('one spot') : ''));
const actions = { draft: tr('Draft'), publish: tr('Publish'), restore: tr('Restore'), discard: tr('Discard draft'), meta_title: tr('Google title'), meta_description: tr('Google description') };
</script>

<template>
    <div class="page">
        <input v-if="changes?.length || history.length" v-model="q" type="search" :placeholder="tr('Search the changes')" :aria-label="tr('Search the changes')">
        <p v-if="q.trim() && !found.length && !past.length" class="empty">{{ tr('No results. Try another word.') }}</p>
        <section>
            <div class="section-head">
                <h2>{{ tr('Drafts waiting to be published') }}</h2>
                <button v-if="drafts.length" type="button" class="primary" :disabled="busy" @click="act('changes/publish', { ids: drafts.map((d) => d.id) }, tr('All drafts published'))">{{ q.trim() ? tr('Publish these') : tr('Publish all') }} ({{ drafts.length }})</button>
            </div>
            <p v-if="changes && !drafts.length && !q.trim()" class="empty">{{ tr('No drafts. Any text you save as a draft shows here before it goes on the site.') }}</p>
            <article v-for="c in drafts" :key="c.id" class="change">
                <p class="muted">{{ localeName[c.locale] }} · {{ place(c) }}</p>
                <del dir="auto">{{ c.published ?? c.original }}</del>
                <ins dir="auto">{{ c.draft }}</ins>
                <div class="actions">
                    <button type="button" :disabled="busy" @click="act('changes/publish', { ids: [c.id] }, tr('Published on the site'))">{{ tr('Publish') }}</button>
                    <button type="button" class="quiet" :disabled="busy" @click="act('changes/discard', { id: c.id }, tr('Draft discarded'))">{{ tr('Discard draft') }}</button>
                </div>
            </article>
        </section>
        <section>
            <h2>{{ tr('Published on the site') }}</h2>
            <p v-if="changes && !live.length && !q.trim()" class="empty">{{ tr('The whole site still has its original texts.') }}</p>
            <article v-for="c in live" :key="c.id" class="change">
                <p class="muted">{{ localeName[c.locale] }} · {{ place(c) }} · {{ c.user }} · {{ when(c.updated_at) }}</p>
                <del dir="auto">{{ c.original }}</del>
                <ins dir="auto">{{ c.published }}</ins>
                <div class="actions">
                    <button v-if="asking !== c.id" type="button" class="quiet" :disabled="busy" @click="asking = c.id">{{ tr('Restore original') }}</button>
                    <button v-else type="button" class="danger" :disabled="busy" @click="act('texts/restore', { id: c.id }, tr('Original text restored'))">{{ tr('Sure? Restore it on the site') }}</button>
                </div>
            </article>
        </section>
        <section v-if="past.length">
            <h2>{{ tr('History') }}</h2>
            <div class="scroll">
                <table>
                    <thead><tr><th>{{ tr('Time') }}</th><th>{{ tr('Who') }}</th><th>{{ tr('Action') }}</th><th>{{ tr('Before') }}</th><th>{{ tr('After') }}</th></tr></thead>
                    <tbody>
                        <tr v-for="h in past" :key="h.id">
                            <td class="nowrap">{{ when(h.created_at) }}</td><td>{{ h.user }}</td><td class="nowrap">{{ actions[h.action] }}</td>
                            <td><span class="clamp" dir="auto">{{ h.before }}</span></td><td><span class="clamp" dir="auto">{{ h.after }}</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</template>
