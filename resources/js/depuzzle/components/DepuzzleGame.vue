<script setup>
import { computed, onMounted, reactive, ref } from 'vue';

const props = defineProps({
    translations: { type: Object, default: () => ({}) },
    locale:       { type: String, default: 'en' },
    initialState: { type: Object, default: null },
});

const isRtl = computed(() => props.locale === 'ar');

function t(key, replacements = {}) {
    const value = key.split('.').reduce((o, k) => (o ? o[k] : undefined), props.translations);
    if (typeof value !== 'string') return key;
    return value.replace(/:(\w+)/g, (_, name) =>
        Object.prototype.hasOwnProperty.call(replacements, name) ? replacements[name] : `:${name}`
    );
}

function bonusLabel(rawBonus, description) {
    if (description && description[props.locale]) return description[props.locale];
    if (!rawBonus || rawBonus === 'none') return '';
    return t(`bonus_types.${rawBonus}`) || rawBonus;
}

const csrf = document.querySelector('meta[name="csrf-token"]')?.content ?? '';
const baseUrl = document.querySelector('meta[name="depuzzle-base"]')?.content ?? '/depuzzle/api';

const state = reactive({
    loading: true,
    error: null,
    pieces: [],
    logoPieces: [],
    missingAssetUrl: null,
    status: 'in_progress',
    attempts_used: 0,
    max_attempts: 2,
    attempts_remaining: 2,
    pendingReward: null,
    acceptedReward: null,
});

const draggingId = ref(null);
const droppedPieceId = ref(null);
const showRewardModal = ref(false);
const showLeadModal = ref(false);
const leadSaved = ref(false);
const submitting = ref(false);

const countryCodes = [
    { code: '20',  name: 'Egypt',          flag: '🇪🇬' },
    { code: '966', name: 'Saudi Arabia',   flag: '🇸🇦' },
    { code: '971', name: 'UAE',            flag: '🇦🇪' },
    { code: '965', name: 'Kuwait',         flag: '🇰🇼' },
    { code: '974', name: 'Qatar',          flag: '🇶🇦' },
    { code: '973', name: 'Bahrain',        flag: '🇧🇭' },
    { code: '968', name: 'Oman',           flag: '🇴🇲' },
    { code: '962', name: 'Jordan',         flag: '🇯🇴' },
    { code: '961', name: 'Lebanon',        flag: '🇱🇧' },
    { code: '963', name: 'Syria',          flag: '🇸🇾' },
    { code: '964', name: 'Iraq',           flag: '🇮🇶' },
    { code: '970', name: 'Palestine',      flag: '🇵🇸' },
    { code: '967', name: 'Yemen',          flag: '🇾🇪' },
    { code: '218', name: 'Libya',          flag: '🇱🇾' },
    { code: '216', name: 'Tunisia',        flag: '🇹🇳' },
    { code: '213', name: 'Algeria',        flag: '🇩🇿' },
    { code: '212', name: 'Morocco',        flag: '🇲🇦' },
    { code: '249', name: 'Sudan',          flag: '🇸🇩' },
    { code: '1',   name: 'USA / Canada',   flag: '🇺🇸' },
    { code: '44',  name: 'UK',             flag: '🇬🇧' },
    { code: '49',  name: 'Germany',        flag: '🇩🇪' },
    { code: '33',  name: 'France',         flag: '🇫🇷' },
    { code: '39',  name: 'Italy',          flag: '🇮🇹' },
    { code: '34',  name: 'Spain',          flag: '🇪🇸' },
    { code: '90',  name: 'Turkey',         flag: '🇹🇷' },
];

const lead = reactive({
    full_name: '',
    country_code: '20',
    phone_local: '',
    email: '',
    honeypot: '',
});
const leadErrors = reactive({});

const boardLocked = computed(() =>
    state.status !== 'in_progress' || !!state.pendingReward
);

const gameOver = computed(() =>
    state.status === 'reward_accepted' || state.status === 'exhausted'
);

async function api(path, { method = 'GET', body = null } = {}) {
    const headers = { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' };
    if (body) headers['Content-Type'] = 'application/json';
    if (csrf) headers['X-CSRF-TOKEN'] = csrf;

    const res = await fetch(`${baseUrl}${path}`, {
        method,
        credentials: 'same-origin',
        headers,
        body: body ? JSON.stringify(body) : null,
    });
    const data = await res.json().catch(() => ({}));
    if (!res.ok || data.ok === false) {
        const msg = data.error || data.message || `Request failed (${res.status})`;
        throw new Error(msg);
    }
    return data.data;
}

function applyState(data) {
    state.pieces = data.pieces;
    state.logoPieces = data.logo_pieces || [];
    state.missingAssetUrl = data.missing_asset_url || null;
    state.status = data.status;
    state.attempts_used = data.attempts_used;
    state.max_attempts = data.max_attempts;
    state.attempts_remaining = data.attempts_remaining;
    state.pendingReward = data.pending_reward;
    state.acceptedReward = data.accepted_reward;
    if (data.lead_submitted) {
        leadSaved.value = true;
    }
}

function hydrate(data) {
    applyState(data);
    if (leadSaved.value) {
        showLeadModal.value = false;
        showRewardModal.value = false;
        droppedPieceId.value = data.accepted_reward?.piece_id ?? 'complete';
    } else {
        if (data.accepted_reward || data.status === 'exhausted') {
            showLeadModal.value = true;
        }
        if (data.pending_reward) {
            droppedPieceId.value = data.pending_reward.piece_id;
            showRewardModal.value = true;
        }
    }
    state.loading = false;
}

async function startGame() {
    if (props.initialState) {
        hydrate(props.initialState);
        return;
    }
    state.loading = true;
    state.error = null;
    try {
        const data = await api('/game/start', { method: 'POST' });
        hydrate(data);
    } catch (e) {
        state.error = e.message;
        state.loading = false;
    }
}

function onDragStart(pieceId, ev) {
    if (boardLocked.value) { ev.preventDefault(); return; }
    draggingId.value = pieceId;
    ev.dataTransfer.effectAllowed = 'move';
    ev.dataTransfer.setData('text/plain', String(pieceId));
}

function onDragOver(ev) {
    if (boardLocked.value) return;
    ev.preventDefault();
    ev.dataTransfer.dropEffect = 'move';
}

async function onDrop(ev) {
    ev.preventDefault();
    if (boardLocked.value) return;
    const pieceId = Number(ev.dataTransfer.getData('text/plain')) || draggingId.value;
    draggingId.value = null;
    if (!pieceId) return;
    await submitAttempt(pieceId);
}

// Touch drag (mobile) — HTML5 drag doesn't work on touch devices
let touchPieceId = null;
let touchGhost = null;

function onTouchStart(pieceId, ev) {
    if (boardLocked.value) return;
    const btn = ev.currentTarget;
    const rect = btn.getBoundingClientRect();
    touchPieceId = pieceId;
    draggingId.value = pieceId;

    touchGhost = btn.cloneNode(true);
    touchGhost.style.position = 'fixed';
    touchGhost.style.left = rect.left + 'px';
    touchGhost.style.top = rect.top + 'px';
    touchGhost.style.width = rect.width + 'px';
    touchGhost.style.height = rect.height + 'px';
    touchGhost.style.margin = '0';
    touchGhost.style.pointerEvents = 'none';
    touchGhost.style.opacity = '.9';
    touchGhost.style.zIndex = '2147483647';
    touchGhost.style.transform = 'scale(1.05)';
    touchGhost.style.transition = 'none';
    document.body.appendChild(touchGhost);

    document.addEventListener('touchmove', onTouchMove, { passive: false });
    document.addEventListener('touchend', onTouchEnd);
    document.addEventListener('touchcancel', onTouchEnd);
}

function onTouchMove(ev) {
    if (!touchGhost) return;
    ev.preventDefault();
    const t = ev.touches[0];
    const rect = touchGhost.getBoundingClientRect();
    touchGhost.style.left = (t.clientX - rect.width / 2) + 'px';
    touchGhost.style.top = (t.clientY - rect.height / 2) + 'px';
}

function onTouchEnd(ev) {
    document.removeEventListener('touchmove', onTouchMove);
    document.removeEventListener('touchend', onTouchEnd);
    document.removeEventListener('touchcancel', onTouchEnd);

    const t = (ev.changedTouches && ev.changedTouches[0]) || null;
    let droppedOnSlot = false;
    if (t && touchGhost) {
        touchGhost.style.display = 'none';
        const el = document.elementFromPoint(t.clientX, t.clientY);
        droppedOnSlot = !!(el && el.closest('.depuzzle-logo-slot.is-missing'));
    }
    if (touchGhost) { touchGhost.remove(); touchGhost = null; }
    const pieceId = touchPieceId;
    touchPieceId = null;
    draggingId.value = null;
    if (droppedOnSlot && pieceId) submitAttempt(pieceId);
}

async function submitAttempt(pieceId) {
    submitting.value = true;
    droppedPieceId.value = pieceId;
    try {
        const data = await api('/game/attempt', { method: 'POST', body: { piece_id: pieceId } });
        state.pendingReward = data.reward;
        applyState(data.state);
        // Let the user admire the completed logo before the reward modal pops up.
        setTimeout(() => { showRewardModal.value = true; }, 2000);
    } catch (e) {
        state.error = e.message;
        droppedPieceId.value = null;
    } finally {
        submitting.value = false;
    }
}

async function decide(decision) {
    submitting.value = true;
    try {
        const data = await api('/game/decide', { method: 'POST', body: { decision } });
        applyState(data);
        showRewardModal.value = false;

        if (decision === 'accept') {
            droppedPieceId.value = data.accepted_reward?.piece_id ?? droppedPieceId.value ?? 'complete';
            showLeadModal.value = true;
        } else if (data.status === 'exhausted') {
            droppedPieceId.value = droppedPieceId.value ?? 'complete';
            showLeadModal.value = true;
        } else {
            droppedPieceId.value = null;
        }
    } catch (e) {
        state.error = e.message;
    } finally {
        submitting.value = false;
    }
}

function validateLead() {
    Object.keys(leadErrors).forEach(k => delete leadErrors[k]);
    if (!lead.full_name || lead.full_name.trim().length < 2) leadErrors.full_name = t('err_full_name');
    const localDigits = (lead.phone_local || '').replace(/\D/g, '');
    if (localDigits.length < 6) leadErrors.phone_number = t('err_phone');
    if (lead.email && !/^\S+@\S+\.\S+$/.test(lead.email)) leadErrors.email = t('err_email');
    return Object.keys(leadErrors).length === 0;
}

async function goBack() {
    submitting.value = true;
    state.error = null;
    try {
        const data = await api('/game/back', { method: 'POST' });
        applyState(data);
        showLeadModal.value = false;
        if (data.pending_reward) {
            state.pendingReward = data.pending_reward;
            droppedPieceId.value = data.pending_reward.piece_id;
            showRewardModal.value = true;
        } else {
            droppedPieceId.value = null;
        }
    } catch (e) {
        state.error = e.message;
    } finally {
        submitting.value = false;
    }
}

async function submitLead() {
    if (!validateLead()) return;
    submitting.value = true;
    try {
        const phone = '+' + lead.country_code + lead.phone_local.replace(/\D/g, '');
        await api('/leads', {
            method: 'POST',
            body: {
                full_name: lead.full_name,
                phone_number: phone,
                email: lead.email,
                honeypot: lead.honeypot,
            },
        });
        leadSaved.value = true;
        showLeadModal.value = false;
    } catch (e) {
        state.error = e.message;
    } finally {
        submitting.value = false;
    }
}

onMounted(startGame);
</script>

<template>
    <div class="depuzzle-root" :dir="isRtl ? 'rtl' : 'ltr'">
        <div v-if="state.loading" class="depuzzle-loading">{{ t('loading') }}</div>

        <div v-else class="depuzzle-shell">
            <div v-if="state.error" class="depuzzle-alert">{{ state.error }}</div>

            <header class="depuzzle-header">
                <p class="depuzzle-sub" v-if="!droppedPieceId">
                    {{ t('subtitle') }}
                    <span v-if="state.status === 'in_progress' && state.attempts_remaining === 1"
                          class="depuzzle-last-attempt">
                        {{ t('last_attempt') }}
                    </span>
                </p>
            </header>

            <div class="depuzzle-board" :class="{ 'is-complete': !!droppedPieceId }">
                <div
                    v-for="lp in state.logoPieces"
                    :key="lp.position"
                    class="depuzzle-logo-slot"
                    :class="{ 'is-missing': lp.is_missing, 'is-filled': lp.is_missing && droppedPieceId, 'is-locked': boardLocked && lp.is_missing }"
                    @dragover="lp.is_missing ? onDragOver($event) : null"
                    @drop="lp.is_missing ? onDrop($event) : null"
                >
                    <template v-if="lp.is_missing">
                        <img v-if="droppedPieceId" :src="state.missingAssetUrl" :alt="'piece-' + lp.position" class="slot-fill-img" />
                        <span v-else class="slot-hint">{{ t('drop_here') }}</span>
                    </template>
                    <img v-else :src="lp.asset_url" :alt="'piece-' + lp.position" />
                </div>
            </div>

            <div class="depuzzle-tray" v-if="!gameOver">
                <button
                    v-for="piece in state.pieces"
                    :key="piece.id"
                    class="depuzzle-piece"
                    :class="{ 'is-used': droppedPieceId === piece.id, 'is-disabled': boardLocked, 'is-dragging': draggingId === piece.id }"
                    :draggable="!boardLocked"
                    :disabled="boardLocked"
                    @dragstart="onDragStart(piece.id, $event)"
                    @touchstart.passive="onTouchStart(piece.id, $event)"
                    @click="!boardLocked && submitAttempt(piece.id)"
                    type="button"
                >
                    <img v-if="state.missingAssetUrl" :src="state.missingAssetUrl" :alt="piece.label" />
                    <span v-else>{{ piece.label }}</span>
                </button>
            </div>

            <Teleport to="body">
            <div v-if="showRewardModal && state.pendingReward" class="depuzzle-modal" :dir="isRtl ? 'rtl' : 'ltr'">
                <div class="depuzzle-modal-body" :dir="isRtl ? 'rtl' : 'ltr'">
                    <h2>{{ t('reward_unlocked', { percent: state.pendingReward.discount_percentage }) }}</h2>
                    <p v-if="bonusLabel(state.pendingReward.bonus_type, state.pendingReward.bonus_description)">
                        {{ t('plus_bonus', { bonus: bonusLabel(state.pendingReward.bonus_type, state.pendingReward.bonus_description) }) }}
                    </p>
                    <div class="depuzzle-modal-actions">
                        <button
                            class="btn-primary"
                            :disabled="submitting"
                            @click="decide('accept')"
                        >{{ t('accept_reward') }}</button>
                        <button
                            v-if="state.attempts_remaining > 1"
                            class="btn-ghost"
                            :disabled="submitting"
                            @click="decide('reject')"
                        >{{ t('try_again', { left: state.attempts_remaining - 1 }) }}</button>
                    </div>
                </div>
            </div>
            </Teleport>

            <Teleport to="body">
            <div v-if="showLeadModal && !leadSaved" class="depuzzle-modal" :dir="isRtl ? 'rtl' : 'ltr'">
                <form class="depuzzle-modal-body" :dir="isRtl ? 'rtl' : 'ltr'" @submit.prevent="submitLead" novalidate>
                    <h2>
                        <template v-if="state.status === 'reward_accepted'">{{ t('claim_reward') }}</template>
                        <template v-else>{{ t('thanks_for_playing') }}</template>
                    </h2>
                    <p v-if="state.acceptedReward" class="lead-reward-summary">
                        {{ t('reward_unlocked', { percent: state.acceptedReward.discount_percentage }) }}
                    </p>
                    <div v-if="state.error" class="depuzzle-alert">{{ state.error }}</div>

                    <label>
                        <span class="field-label">
                            {{ t('full_name') }}
                            <span class="badge-required">{{ t('required') }}</span>
                        </span>
                        <input type="text" v-model="lead.full_name" autocomplete="name" />
                        <span v-if="leadErrors.full_name" class="field-error">{{ leadErrors.full_name }}</span>
                    </label>
                    <label>
                        <span class="field-label">
                            {{ t('phone') }}
                            <span class="badge-required">{{ t('required') }}</span>
                        </span>
                        <div class="phone-row" dir="ltr">
                            <select v-model="lead.country_code" class="phone-country" aria-label="Country code">
                                <option v-for="c in countryCodes" :key="c.code" :value="c.code">
                                    {{ c.flag }} +{{ c.code }}
                                </option>
                            </select>
                            <input type="tel" v-model="lead.phone_local" autocomplete="tel-national" inputmode="numeric" class="phone-input" />
                        </div>
                        <span v-if="leadErrors.phone_number" class="field-error">{{ leadErrors.phone_number }}</span>
                    </label>
                    <label>
                        <span class="field-label">
                            {{ t('email') }}
                            <span class="badge-optional">{{ t('optional') }}</span>
                        </span>
                        <input type="email" v-model="lead.email" autocomplete="email" dir="ltr" />
                        <span v-if="leadErrors.email" class="field-error">{{ leadErrors.email }}</span>
                    </label>

                    <input type="text" v-model="lead.honeypot" tabindex="-1" autocomplete="off"
                        style="position:absolute;left:-10000px;top:-10000px;height:1px;width:1px;" />

                    <div class="depuzzle-modal-actions">
                        <button type="submit" class="btn-primary" :disabled="submitting">
                            {{ submitting ? t('submitting') : t('submit') }}
                        </button>
                        <button type="button"
                                v-if="state.attempts_remaining > 0 && state.status === 'reward_accepted'"
                                class="btn-ghost"
                                :disabled="submitting"
                                @click="goBack">
                            ← {{ t('back') }}
                        </button>
                    </div>
                </form>
            </div>
            </Teleport>

            <div v-if="leadSaved" class="depuzzle-thanks">
                <div v-if="state.acceptedReward" class="final-reward">
                    <div class="final-reward-tag">{{ t('claim_reward') }}</div>
                    <div class="final-reward-percent">
                        {{ state.acceptedReward.discount_percentage }}<span>%</span>
                    </div>
                    <div class="final-reward-off">{{ t('your_discount') }}</div>
                    <div v-if="bonusLabel(state.acceptedReward.bonus_type, state.acceptedReward.bonus_description)"
                         class="final-reward-bonus">
                        + {{ bonusLabel(state.acceptedReward.bonus_type, state.acceptedReward.bonus_description) }}
                    </div>
                    <div v-if="state.acceptedReward.bonus_payload?.code" class="final-reward-code">
                        <span class="code-label">{{ isRtl ? 'الكود' : 'Code' }}</span>
                        <span class="code-value">{{ state.acceptedReward.bonus_payload.code }}</span>
                    </div>
                </div>
                <h2>{{ t('all_set_title') }}</h2>
                <p>{{ t('all_set_body') }}</p>
            </div>
        </div>
    </div>
</template>

<style>
/* Brand palette: #062842 navy, #d16f2b orange, #d16f2b gold */
.depuzzle-root {
    max-width: 960px; margin: 0 auto; padding: .5rem 1rem;
    font-family: inherit; color: #fff;
}
.depuzzle-loading {
    text-align: center; padding: 4rem 0; color: rgba(255,255,255,.8);
    letter-spacing: .05em;
}
.depuzzle-alert {
    background: rgba(255, 60, 60, .15); color: #ffb3b3;
    border: 1px solid rgba(255, 60, 60, .35);
    padding: .75rem 1rem; border-radius: .75rem; margin-bottom: 1rem;
    backdrop-filter: blur(6px);
}

.depuzzle-header { text-align: center; margin-bottom: 1.25rem; }
.depuzzle-header h1 {
    margin: 0 0 .5rem; font-size: clamp(1.4rem, 5vw, 2.8rem);
    font-weight: 800; letter-spacing: -.02em;
    background: linear-gradient(135deg, #fff 0%, #d16f2b 50%, #d16f2b 100%);
    -webkit-background-clip: text; background-clip: text;
    -webkit-text-fill-color: transparent; color: transparent;
}
.depuzzle-sub {
    margin: 0; color: rgba(255,255,255,.72); font-size: 1rem;
}
.depuzzle-sub span {
    display: inline-block; margin-inline-start: .5rem;
    padding: .2rem .65rem; border-radius: 999px;
    background: rgba(209, 111, 43, .12);
    border: 1px solid rgba(209, 111, 43, .3);
    color: #d16f2b; font-size: .85rem; font-weight: 600;
}
.depuzzle-last-attempt {
    display: inline-block;
    margin-inline-start: .5rem;
    padding: .2rem .7rem;
    background: rgba(220, 38, 38, .18);
    border: 1px solid rgba(220, 38, 38, .55);
    color: #ff6b6b !important;
    border-radius: 999px;
    font-weight: 700; font-size: .82rem;
    animation: pulse-red 1.4s ease-in-out infinite;
    white-space: nowrap;
    vertical-align: middle;
}
@keyframes pulse-red {
    0%, 100% { box-shadow: 0 0 0 0 rgba(220, 38, 38, .35); }
    50%      { box-shadow: 0 0 0 8px rgba(220, 38, 38, 0); }
}

.depuzzle-board {
    display: flex; justify-content: center; align-items: center;
    gap: 2px; margin: 1rem 0; flex-wrap: nowrap;
    padding: clamp(.4rem, 1.2vw, .75rem);
    background: rgba(255,255,255,.02);
    border: 1px solid rgba(255,255,255,.08);
    border-radius: 1.25rem;
    backdrop-filter: blur(8px);
    direction: ltr;
    transition: gap .5s cubic-bezier(.4,0,.2,1),
                padding .5s cubic-bezier(.4,0,.2,1),
                background .5s, border-color .5s;
}
.depuzzle-board.is-complete {
    gap: 0;
    padding: 0;
    background: transparent;
    border-color: transparent;
    backdrop-filter: none;
}
.depuzzle-board.is-complete .depuzzle-logo-slot {
    width: auto !important;
    height: clamp(80px, 24vw, 140px);
    border: 0 !important;
    border-radius: 0 !important;
    background: transparent !important;
    box-shadow: none !important;
    animation: none !important;
    overflow: visible;
}
.depuzzle-board.is-complete .depuzzle-logo-slot::before {
    display: none;
}
.depuzzle-board.is-complete .depuzzle-logo-slot > img,
.depuzzle-board.is-complete .depuzzle-logo-slot .slot-fill-img {
    width: auto !important;
    height: 100% !important;
    display: block;
    object-fit: contain;
}
.depuzzle-tray {
    direction: ltr;
}
.depuzzle-logo-slot {
    width: clamp(80px, 24vw, 140px);
    height: clamp(80px, 24vw, 140px);
    display: flex; align-items: center; justify-content: center;
    position: relative; overflow: hidden;
    border-radius: .65rem;
    background: transparent;
    transition: all .3s cubic-bezier(.4,0,.2,1);
}
.depuzzle-logo-slot > img {
    width: 100%; height: 100%; object-fit: contain;
    pointer-events: none;
}
.depuzzle-logo-slot.is-missing {
    border: 2px dashed rgba(209, 111, 43, .6);
    background: rgba(255,255,255,.03);
    color: rgba(209, 111, 43, .95);
}
.depuzzle-logo-slot.is-missing .slot-hint {
    font-size: .85rem; font-weight: 600; text-align: center; padding: .5rem;
    letter-spacing: .02em;
}
.depuzzle-logo-slot.is-missing::before {
    content: ''; position: absolute; inset: -2px; border-radius: inherit;
    background: conic-gradient(from 0deg, transparent, rgba(209,111,43,.5), transparent 30%);
    animation: slot-rotate 4s linear infinite;
    opacity: 0; transition: opacity .3s;
    z-index: -1;
}
.depuzzle-logo-slot.is-missing:not(.is-filled):not(.is-locked):hover::before { opacity: 1; }
.depuzzle-logo-slot.is-filled {
    border-style: solid; border-color: #d16f2b;
    background: linear-gradient(135deg, rgba(209,111,43,.18), rgba(209,111,43,.08));
    box-shadow: 0 0 40px rgba(209, 111, 43, .45);
    animation: slot-pulse .5s ease-out;
}
.depuzzle-logo-slot.is-filled .slot-fill-img {
    width: 100%; height: 100%; object-fit: contain;
}
.depuzzle-logo-slot.is-locked { opacity: .8; }
@keyframes slot-rotate { to { transform: rotate(360deg); } }
@keyframes slot-pulse {
    0%   { transform: scale(.92); }
    50%  { transform: scale(1.05); }
    100% { transform: scale(1); }
}

.depuzzle-tray {
    display: flex; justify-content: center;
    gap: clamp(.5rem, 2vw, 1.25rem);
    flex-wrap: wrap; margin-top: .5rem;
}
.depuzzle-piece {
    width: clamp(80px, 22vw, 130px);
    height: clamp(80px, 22vw, 130px);
    border-radius: 1rem;
    border: 1px solid rgba(255,255,255,.12);
    background: linear-gradient(145deg, rgba(255,255,255,.08), rgba(255,255,255,.02));
    backdrop-filter: blur(10px);
    cursor: grab; padding: 0; overflow: hidden;
    transition: all .25s cubic-bezier(.4,0,.2,1);
    position: relative;
    box-shadow: 0 8px 24px rgba(0,0,0,.25);
}
.depuzzle-piece::after {
    content: ''; position: absolute; inset: 0; border-radius: inherit;
    background: linear-gradient(135deg, rgba(209,111,43,.15) 0%, transparent 50%, rgba(209,111,43,.15) 100%);
    opacity: 0; transition: opacity .25s;
    pointer-events: none;
}
.depuzzle-piece:hover:not(.is-disabled) {
    transform: translateY(-6px) scale(1.03);
    border-color: rgba(209, 111, 43, .5);
    box-shadow: 0 16px 40px rgba(0,0,0,.35), 0 0 20px rgba(209, 111, 43, .25);
}
.depuzzle-piece:hover:not(.is-disabled)::after { opacity: 1; }
.depuzzle-piece:active:not(.is-disabled) { transform: translateY(-3px) scale(1.01); cursor: grabbing; }
.depuzzle-piece img { width: 100%; height: 100%; object-fit: contain; pointer-events: none; padding: 12px; }
.depuzzle-piece span { color: rgba(255,255,255,.85); font-weight: 600; font-size: .95rem; }
.depuzzle-piece.is-used { opacity: .25; filter: grayscale(1); }
.depuzzle-piece.is-disabled { cursor: not-allowed; opacity: .4; }
.depuzzle-piece.is-dragging { opacity: .3; }
.depuzzle-piece { touch-action: none; }

.depuzzle-modal {
    position: fixed; inset: 0;
    background: #041a2d;
    z-index: 2147483640;
    padding: 6rem 1rem 2rem;
    overflow-y: auto;
    -webkit-overflow-scrolling: touch;
    animation: modal-fade .25s ease-out;
}
@keyframes modal-fade { from { opacity: 0; } to { opacity: 1; } }
.depuzzle-modal-body {
    background: linear-gradient(155deg, #0b3a5f 0%, #062842 100%);
    border: 1px solid rgba(209, 111, 43, .25);
    border-radius: 1.25rem; padding: 2rem;
    max-width: 460px; width: 100%;
    display: flex; flex-direction: column; gap: .85rem;
    box-shadow: 0 25px 60px rgba(0,0,0,.5), 0 0 40px rgba(209, 111, 43, .12);
    color: #fff;
    animation: modal-rise .35s cubic-bezier(.2,.9,.3,1.1);
    margin: 0 auto;
}
@keyframes modal-rise {
    from { transform: translateY(20px) scale(.96); opacity: 0; }
    to   { transform: translateY(0) scale(1); opacity: 1; }
}
.depuzzle-modal-body h2 {
    margin: 0 0 .5rem; font-size: 1.6rem; font-weight: 800;
    background: linear-gradient(135deg, #d16f2b, #d16f2b);
    -webkit-background-clip: text; background-clip: text;
    -webkit-text-fill-color: transparent; color: transparent;
    text-align: center;
}
.depuzzle-modal-body > p { margin: 0; color: rgba(255,255,255,.85); text-align: center; }
.lead-reward-summary {
    font-size: 1.1rem; font-weight: 700;
    color: #d16f2b !important;
    margin-bottom: .5rem !important;
}
.depuzzle-modal-body label {
    display: flex; flex-direction: column; gap: .35rem;
    font-size: .88rem; color: rgba(255,255,255,.75);
    font-weight: 500;
}
.depuzzle-modal-body input {
    padding: .7rem .9rem;
    background: rgba(255,255,255,.06);
    border: 1px solid rgba(255,255,255,.15);
    border-radius: .65rem; font-size: 16px;
    color: #fff; width: 100%;
    transition: border-color .2s, background .2s;
}
.depuzzle-modal-body input::placeholder { color: rgba(255,255,255,.4); }
.depuzzle-modal-body input:focus {
    outline: none; border-color: #d16f2b;
    background: rgba(209, 111, 43, .08);
}
.field-error { color: #ff8a8a; font-size: .78rem; }
.field-label {
    display: flex; align-items: center; gap: .4rem;
    font-weight: 600; color: rgba(255,255,255,.85); font-size: .9rem;
    margin-bottom: .1rem;
}
.badge-required {
    font-size: .75rem; font-weight: 700;
    color: #ff8a8a;
}
.badge-optional {
    font-size: .75rem; font-weight: 600;
    color: rgba(255,255,255,.55);
}

.phone-row {
    display: flex; gap: .4rem; align-items: stretch;
    width: 100%;
}
.phone-country {
    flex: 0 0 auto; width: 110px; max-width: 110px;
    padding: .7rem .5rem;
    background: rgba(255,255,255,.06);
    border: 1px solid rgba(255,255,255,.15);
    border-radius: .65rem;
    color: #fff; font-size: 16px;
    cursor: pointer;
    appearance: none; -webkit-appearance: none;
}
.phone-country option { background: #062842; color: #fff; }
.phone-country:focus {
    outline: none; border-color: #d16f2b;
    background: rgba(209, 111, 43, .08);
}
.phone-input { flex: 1; min-width: 0; }

.depuzzle-modal-actions {
    display: flex; gap: .6rem; margin-top: 1.25rem; flex-wrap: wrap;
    justify-content: flex-start;
}
[dir="rtl"] .depuzzle-modal-actions { flex-direction: row-reverse; text-align: right; }
[dir="rtl"] .depuzzle-modal-actions .btn-primary,
[dir="rtl"] .depuzzle-modal-actions .btn-ghost { text-align: center; }

.btn-primary {
    background: linear-gradient(135deg, #d16f2b 0%, #d16f2b 100%);
    color: #fff; border: 0; padding: .85rem 1.5rem;
    border-radius: .7rem; cursor: pointer; font-weight: 700;
    font-size: 1rem; letter-spacing: .01em;
    box-shadow: 0 6px 18px rgba(209, 111, 43, .4);
    transition: all .2s cubic-bezier(.4,0,.2,1);
    flex: 1; min-width: 140px;
}
.btn-primary:hover:not(:disabled) {
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(209, 111, 43, .5);
}
.btn-primary:disabled { opacity: .6; cursor: not-allowed; }

.btn-ghost {
    background: transparent; color: #d16f2b;
    border: 1px solid rgba(209, 111, 43, .4);
    padding: .85rem 1.25rem; border-radius: .7rem;
    cursor: pointer; font-weight: 600;
    transition: all .2s;
}
.btn-ghost:hover:not(:disabled) {
    background: rgba(209, 111, 43, .1);
    border-color: #d16f2b;
}

.depuzzle-thanks {
    text-align: center; padding: 3rem 1rem;
    color: #fff;
}
.depuzzle-thanks h2 {
    font-size: 2rem; font-weight: 800;
    background: linear-gradient(135deg, #d16f2b, #d16f2b);
    -webkit-background-clip: text; background-clip: text;
    -webkit-text-fill-color: transparent; color: transparent;
    margin-bottom: .5rem;
}
.depuzzle-thanks p { color: rgba(255,255,255,.75); }

.final-reward {
    max-width: 420px; margin: 0 auto 2rem;
    padding: 2rem 1.5rem;
    background: linear-gradient(145deg, rgba(209,111,43,.12) 0%, rgba(209,111,43,.12) 100%);
    border: 1px solid rgba(209, 111, 43, .3);
    border-radius: 1.25rem;
    box-shadow: 0 10px 40px rgba(0,0,0,.3), 0 0 30px rgba(209, 111, 43, .15);
    position: relative; overflow: hidden;
    animation: reward-pop .6s cubic-bezier(.2,.9,.3,1.1);
}
.final-reward::before {
    content: ''; position: absolute; inset: 0;
    background: conic-gradient(from 0deg, transparent, rgba(209,111,43,.25), transparent 25%);
    animation: slot-rotate 6s linear infinite;
    z-index: -1;
}
@keyframes reward-pop {
    0%   { transform: scale(.85) translateY(10px); opacity: 0; }
    100% { transform: scale(1) translateY(0); opacity: 1; }
}
.final-reward-tag {
    display: inline-block;
    padding: .25rem .75rem;
    background: rgba(255,255,255,.1);
    border: 1px solid rgba(209,111,43,.3);
    border-radius: 999px;
    font-size: .75rem; font-weight: 600; letter-spacing: .08em;
    color: #d16f2b; text-transform: uppercase;
    margin-bottom: 1rem;
}
.final-reward-percent {
    font-size: clamp(3.5rem, 10vw, 5rem);
    font-weight: 900;
    line-height: 1;
    background: linear-gradient(135deg, #d16f2b 0%, #d16f2b 100%);
    -webkit-background-clip: text; background-clip: text;
    -webkit-text-fill-color: transparent; color: transparent;
}
.final-reward-percent span {
    font-size: .5em; vertical-align: top; margin-inline-start: .1em;
}
.final-reward-off {
    color: rgba(255,255,255,.65); font-size: .9rem;
    letter-spacing: .05em; text-transform: uppercase; margin-bottom: .5rem;
}
.final-reward-bonus {
    margin-top: 1rem;
    padding: .6rem 1rem;
    background: rgba(209,111,43,.12);
    border: 1px solid rgba(209,111,43,.35);
    border-radius: .65rem;
    color: #d16f2b; font-weight: 600;
}
.final-reward-code {
    margin-top: .75rem;
    padding: .75rem 1rem;
    background: rgba(0, 0, 0, .3);
    border: 1px dashed rgba(209,111,43,.5);
    border-radius: .65rem;
    display: flex; align-items: center; justify-content: center; gap: .75rem;
}
.final-reward-code .code-label {
    font-size: .75rem; color: rgba(255,255,255,.6);
    text-transform: uppercase; letter-spacing: .08em;
}
.final-reward-code .code-value {
    font-family: 'Courier New', monospace;
    font-size: 1.15rem; font-weight: 700; color: #d16f2b;
    letter-spacing: .08em;
}

@media (max-width: 640px) {
    .depuzzle-root { padding: .5rem; }
    .depuzzle-header h1 { font-size: clamp(1.4rem, 6vw, 2rem); }
    .depuzzle-sub { font-size: .85rem; padding: 0 .5rem; }
    .depuzzle-modal { padding: 5rem 1rem 2rem; }
    .depuzzle-modal-body { padding: 1.25rem; border-radius: 1rem; }
    .depuzzle-modal-body h2 { font-size: 1.3rem; }
    .final-reward { padding: 1.5rem 1rem; }
    .final-reward-percent { font-size: clamp(2.8rem, 14vw, 4rem); }
    .phone-country { width: 95px; max-width: 95px; padding: .6rem .4rem; }
    .depuzzle-modal-actions .btn-primary,
    .depuzzle-modal-actions .btn-ghost { flex: 1 1 100%; }
}

</style>
