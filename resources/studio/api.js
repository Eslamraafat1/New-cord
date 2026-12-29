import { reactive } from 'vue';
import ar from './ar.js';

// The dashboard language (not the language of the texts being edited).
export const lang = document.documentElement.lang === 'ar' ? 'ar' : 'en';
export const tr = (text, values = {}) => (lang === 'ar' ? ar[text] ?? text : text).replace(/\{(\w+)\}/g, (all, name) => values[name] ?? all);

export const store = reactive({ drafts: 0, toast: null });

let timer;
export function toast(message, bad = false) {
    store.toast = { message, bad };
    clearTimeout(timer);
    timer = setTimeout(() => (store.toast = null), bad ? 7000 : 3000);
}

export async function api(path, body) {
    let response;
    try {
        response = await fetch(`/admin/studio/api/${path}`, {
            method: body ? 'POST' : 'GET',
            headers: {
                Accept: 'application/json',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
            },
            body: body && JSON.stringify(body),
        });
    } catch {
        throw new Error(tr('Could not reach the server. Try again.'));
    }
    if (response.status === 401 || response.status === 419) {
        throw new Error(tr('Your session has ended. Refresh the page and sign in again.'));
    }
    const data = await response.json().catch(() => ({}));
    if (!response.ok) {
        throw new Error(response.status === 422 ? Object.values(data.errors)[0][0] : tr('Server error. Your change was not saved.'));
    }
    if ('drafts' in data) store.drafts = data.drafts;
    return data;
}

export const patternOf = (text) => {
    let i = 0;
    return text.replace(/[0-9]+/g, () => `{${++i}}`);
};
// Markers the page fills in while running, e.g. ":n of :t" or "{q}".
export const markersOf = (text) => [...new Set(text.match(/:[a-z]+\b|\{\w+\}/g) || [])];

export const kindLabel = (kind) => {
    const [type, name] = kind.split(':');
    if (type === 'json') return tr('Google data');
    if (type === 'text') return { title: tr('Browser title'), h1: tr('Main heading'), h2: tr('Heading'), h3: tr('Heading'), h4: tr('Heading'), a: tr('Link'), button: tr('Button'), label: tr('Field label'), option: tr('Option'), li: tr('List item'), p: tr('Paragraph') }[name] || tr('Text');
    if (/^(og|twitter):/.test(kind.slice(5))) return tr('Social sharing');
    return { alt: tr('Image description'), placeholder: tr('Field hint'), description: tr('Google description'), keywords: tr('Keywords'), title: tr('Google title') }[name] || tr('Hidden label');
};
export const localeName = { ar: tr('Arabic'), en: 'English' };
export const pathLabel = (path) => (path === '' ? tr('Home') : path === 'ar' ? tr('Home') : `/${path}`);
export const when = (value) => new Date(value.replace(' ', 'T') + 'Z').toLocaleString(lang === 'ar' ? 'ar-EG' : 'en-GB', { dateStyle: 'medium', timeStyle: 'short' });
