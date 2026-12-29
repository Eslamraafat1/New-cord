<script setup>
import { computed, reactive, ref, watch } from 'vue';
import { api, lang, localeName, markersOf, patternOf, store, toast, tr } from '../api';

// target: { locale, original, path?, nth? } — without a path, edits apply to the whole site.
const props = defineProps({ target: Object });
const emit = defineEmits(['saved']);

const sides = ref([]);
const scope = ref('all');
const loading = ref(false);
const saving = ref(false);
const error = ref('');
const asking = ref(false);

const where = (side, s) => ({
    path: s === 'all' ? null : `/${side.path}`,
    nth: s === 'spot' ? side.nth : 0,
});
const matches = (side, s) => (o) => (s === 'all' ? o.path === null : o.path === side.path && o.nth === (s === 'spot' ? side.nth : 0));
const live = (o) => o.draft ?? o.published;

function fill(side) {
    const edit = side.overrides.find(matches(side, scope.value));
    const wider = side.overrides.find(matches(side, 'page')) || side.overrides.find(matches(side, 'all'));
    side.edit = edit || null;
    side.numbers = edit ? edit.original !== side.original : false;
    side.value = edit ? live(edit) : side.numbers ? patternOf(side.original) : (wider && wider.original === side.original ? live(wider) : side.original);
    side.loaded = side.value;
}

async function load() {
    if (!props.target) return;
    loading.value = true;
    error.value = '';
    asking.value = false;
    const asked = props.target;
    const key = JSON.stringify(asked);
    try {
        const { path } = asked;
        const data = await api('texts/lookup', { ...asked, path: path === undefined ? undefined : `/${path}` });
        if (key !== JSON.stringify(props.target)) return;
        const main = { ...data.text, path, nth: asked.nth };
        const list = [main, data.pair].filter(Boolean).map((s) => reactive({ ...s }));
        scope.value = path === undefined ? 'all' : ['spot', 'page', 'all'].find((s) => main.overrides.some(matches(main, s))) || 'all';
        list.forEach(fill);
        sides.value = list.sort((a) => (a.locale === lang ? -1 : 1));
    } catch (e) {
        error.value = e.message;
    } finally {
        loading.value = false;
    }
}
// Compare by content: a preview reload hands over an equal target and must not wipe what is being typed.
watch(() => JSON.stringify(props.target), load, { immediate: true });
const setScope = (s) => {
    scope.value = s;
    sides.value.forEach(fill);
};
const toggleNumbers = (side) => {
    side.value = side.numbers ? patternOf(side.value) : side.original;
};

const hasPage = computed(() => props.target?.path !== undefined);
const changed = computed(() => sides.value.filter((s) => s.value.trim() !== s.loaded.trim()));
const drafts = computed(() => sides.value.filter((s) => s.edit?.draft != null));
const missing = (side) => markersOf(side.numbers ? patternOf(side.original) : side.original).filter((m) => !side.value.includes(m));
const rows = (text) => Math.min(12, Math.max(2, Math.ceil(text.length / 38)));

async function save(publish) {
    const items = (publish ? [...new Set([...changed.value, ...drafts.value])] : changed.value).map((s) => ({
        locale: s.locale,
        original: s.numbers ? patternOf(s.original) : s.original,
        value: s.value,
        ...where(s, scope.value),
    }));
    if (!items.length) return;
    saving.value = true;
    error.value = '';
    try {
        await api('texts/save', { items, publish });
        toast(publish ? tr('Published on the site') : tr('Saved as a draft'));
        await load();
        emit('saved');
    } catch (e) {
        error.value = e.message;
    } finally {
        saving.value = false;
    }
}
async function restore() {
    saving.value = true;
    try {
        for (const s of sides.value) if (s.edit) await api('texts/restore', { id: s.edit.id });
        toast(tr('Original text restored'));
        await load();
        emit('saved');
    } catch (e) {
        error.value = e.message;
    } finally {
        saving.value = false;
    }
}
const edited = computed(() => sides.value.some((s) => s.edit));
const sourceName = { db: tr('Database content'), code: tr('Fixed design text'), lang: tr('Translation file'), new: tr('New text, not listed yet') };
</script>

<template>
    <form class="panel" @submit.prevent="save(true)">
        <p v-if="loading && !sides.length" class="muted">{{ tr('Loading…') }}</p>
        <fieldset v-if="hasPage && sides.length" class="scope">
            <legend>{{ tr('Where should the change show?') }}</legend>
            <label v-for="[key, name] in [['all', tr('Whole site')], ['page', tr('This page')], ['spot', tr('Only this spot')]]" :key="key">
                <input type="radio" name="scope" :checked="scope === key" @change="setScope(key)"><span>{{ name }}</span>
            </label>
        </fieldset>
        <div v-for="side in sides" :key="side.locale + side.original" class="side">
            <div class="side-head">
                <label :for="`t-${side.locale}`">{{ localeName[side.locale] }}</label>
                <span v-if="side.edit?.draft != null" class="chip draft">{{ tr('Draft') }}</span>
                <span v-else-if="side.edit" class="chip live">{{ tr('Edited and published') }}</span>
            </div>
            <textarea :id="`t-${side.locale}`" v-model="side.value" :dir="side.locale === 'ar' ? 'rtl' : 'ltr'" :lang="side.locale" :rows="rows(side.value)"></textarea>
            <p v-if="missing(side).length" class="warn">
                {{ tr('The original has a marker that fills in by itself:') }} <code v-for="m in missing(side)" :key="m" dir="ltr">{{ m }}</code>. {{ tr('Keep it in the text so it keeps working.') }}
            </p>
            <label v-if="/[0-9]/.test(side.original) && patternOf(side.original) !== '{1}'" class="check">
                <input v-model="side.numbers" type="checkbox" :disabled="!!side.edit" @change="toggleNumbers(side)"> {{ tr('The number changes by itself (like the number of articles)') }}
            </label>
            <p v-if="side.value !== side.original" class="was"><b>{{ tr('Original:') }}</b> <bdi :lang="side.locale">{{ side.original }}</bdi></p>
            <p class="meta">
                {{ sourceName[side.source] }}<template v-if="scope === 'all' && side.pages"> · {{ tr(side.pages === 1 ? 'on 1 page' : 'on {n} pages', { n: side.pages }) }}</template>
            </p>
        </div>
        <p v-if="sides.length === 1" class="note">{{ tr('No match was found for this text in the other language. Open the page in that language and edit it there.') }}</p>
        <p v-if="error" class="warn" role="alert">{{ error }}</p>
        <div v-if="sides.length" class="actions">
            <button class="primary" :disabled="saving || (!changed.length && !drafts.length)">{{ tr('Publish') }}</button>
            <button type="button" :disabled="saving || !changed.length" @click="save(false)">{{ tr('Save draft') }}</button>
            <button v-if="edited && !asking" type="button" class="quiet" :disabled="saving" @click="asking = true">{{ tr('Restore original') }}</button>
            <button v-if="asking" type="button" class="danger" :disabled="saving" @click="restore">{{ tr('Sure? Restore it on the site') }}</button>
        </div>
    </form>
</template>
