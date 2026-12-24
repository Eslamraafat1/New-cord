// headerSearch.js — the site search palette ("/" or any [data-cx-find] trigger) and the
// search results page. The palette searches the site's own pages instantly on the client:
// its index is harvested from links already in the DOM (header nav + mega panels, the Cord
// Assistant, the footer and the utility strip), so it always matches the current locale and
// the data in the dashboard. A final action submits the existing POST form (name="q") for
// a full-text search across news and marketing news.

const html = document.documentElement;

/* ------------------------------------------------------------------ text folding
   Case-, accent- and Arabic-insensitive matching. fold() returns the folded string plus a
   map from every folded character back to its index in the source, for highlighting. */
const MARKS = /[\u0610-\u061A\u064B-\u065F\u0670\u06D6-\u06ED\u0640]/; // tashkeel + tatweel
const SEP = /[\s\-_/\\.,:;|·•()[\]{}'"“”‘’«»!?&+،؛؟]/;
const FOLD = { 'أ': 'ا', 'إ': 'ا', 'آ': 'ا', 'ٱ': 'ا', 'ى': 'ي', 'ة': 'ه', 'ؤ': 'و', 'ئ': 'ي', 'ی': 'ي', 'ک': 'ك' };

function fold(source) {
  const str = String(source || '');
  let text = '';
  const map = [];
  let space = true;
  for (let i = 0; i < str.length; i += 1) {
    const ch = str[i];
    if (MARKS.test(ch)) continue;
    if (SEP.test(ch)) {
      if (!space) { text += ' '; map.push(i); space = true; }
      continue;
    }
    let out = FOLD[ch];
    if (!out) {
      const code = ch.charCodeAt(0);
      if (code >= 0x660 && code <= 0x669) out = String(code - 0x660);
      else if (code >= 0x6f0 && code <= 0x6f9) out = String(code - 0x6f0);
      else {
        out = ch.toLowerCase();
        if (code >= 0xc0 && code < 0x250) out = out.normalize('NFD').replace(/[\u0300-\u036f]/g, '');
      }
    }
    for (const c of out) { text += c; map.push(i); }
    space = false;
  }
  if (text.endsWith(' ')) { text = text.slice(0, -1); map.pop(); }
  return { text, map };
}

// First occurrence of t in text, preferring one at a word start ("ال" counts as a prefix).
function findToken(text, t) {
  let i = text.indexOf(t);
  if (i < 0) return null;
  const first = i;
  while (i >= 0) {
    if (i === 0 || text[i - 1] === ' ') return { i, start: true };
    if (i >= 2 && text.slice(i - 2, i) === 'ال' && (i === 2 || text[i - 3] === ' ')) return { i, start: true };
    i = text.indexOf(t, i + 1);
  }
  return { i: first, start: false };
}

// Loose subsequence match for small typos ("servces"), only within a short window.
function fuzzy(text, t) {
  if (t.length < 3) return false;
  let from = text.indexOf(t[0]);
  while (from >= 0) {
    let k = 1;
    let j = from + 1;
    for (; j < text.length && k < t.length && j - from <= t.length * 2; j += 1) if (text[j] === t[k]) k += 1;
    if (k === t.length) return true;
    from = text.indexOf(t[0], from + 1);
  }
  return false;
}

function scoreItem(item, tokens, whole) {
  let total = 0;
  const ranges = [];
  for (const t of tokens) {
    // A single character only counts at the start of a word of the label or an alias;
    // anywhere else (descriptions, URL slugs, mid-word) it matches nearly everything.
    const single = t.length < 2;
    let s = 0;
    const hit = findToken(item.fl.text, t);
    if (hit && (!single || hit.start)) {
      s = hit.i === 0 ? 100 : hit.start ? 72 : 42;
      const a = item.fl.map[hit.i];
      let b = item.fl.map[hit.i + t.length - 1] + 1;
      while (b < item.label.length && MARKS.test(item.label[b])) b += 1;
      ranges.push([a, b]);
    } else {
      const fields = single ? [[item.fa, 40, 0]] : [[item.fa, 40, 28], [item.fd, 26, 18], [item.fk, 16, 10], [item.fg, 12, 12]];
      for (const [field, start, mid] of fields) {
        const h = field && findToken(field, t);
        if (h && (h.start ? start : mid)) { s = h.start ? start : mid; break; }
      }
      if (!s && !single && fuzzy(item.fl.text, t)) s = 6;
    }
    if (!s) return null;
    total += s;
  }
  if (item.fl.text === whole) total += 60;
  else if (item.fl.text.startsWith(whole)) total += 30;
  if (item.quick) total += 3;
  if (item.here) total -= 5;
  return { score: total, ranges };
}

function runSearch(items, query) {
  const whole = fold(query).text.trim();
  if (!whole) return [];
  const tokens = [...new Set(whole.split(' ').filter(Boolean))].slice(0, 6);
  // Dotted or spaced acronyms ("S.E.O", "u x") also try their letters run together.
  const compact = tokens.length > 1 && tokens.every((t) => t.length <= 2) ? tokens.join('') : '';
  const out = [];
  items.forEach((item) => {
    let r = scoreItem(item, tokens, whole);
    if (compact) {
      const c = scoreItem(item, [compact], compact);
      if (c && (!r || c.score > r.score)) r = c;
    }
    if (r) out.push({ item, ...r });
  });
  return out.sort((a, b) => b.score - a.score || a.item.label.length - b.item.label.length || a.item.order - b.item.order);
}

function highlight(el, str, ranges = []) {
  const merged = [];
  ranges.slice().sort((a, b) => a[0] - b[0]).forEach(([a, b]) => {
    const last = merged[merged.length - 1];
    if (last && a <= last[1]) last[1] = Math.max(last[1], b);
    else merged.push([a, b]);
  });
  let pos = 0;
  merged.forEach(([a, b]) => {
    if (a > pos) el.append(str.slice(pos, a));
    const mark = document.createElement('mark');
    mark.textContent = str.slice(a, b);
    el.append(mark);
    pos = b;
  });
  if (pos < str.length) el.append(str.slice(pos));
}

/* ------------------------------------------------------------------ index harvest */
const GROUP_RANK = { services: 0, work: 1, company: 2, news: 3, contact: 4, pages: 5, elsewhere: 6 };
const SVG = {
  search: '<circle cx="11" cy="11" r="6.5"/><path d="m20 20-4.4-4.4"/>',
  page: '<path d="M6.5 3.5h7l4 4v13h-11z"/><path d="M13.5 3.5v4h4M9.5 12.5h5M9.5 16h5"/>',
  out: '<path d="M7 17 17 7M8.5 7H17v8.5"/>',
  phone: '<path d="M5.5 3.5h3l2 5-2.5 1.5a11 11 0 0 0 6 6l1.5-2.5 5 2v3a2 2 0 0 1-2 2A16.5 16.5 0 0 1 3.5 5.5a2 2 0 0 1 2-2z"/>',
  history: '<path d="M4 12a8 8 0 1 0 2.4-5.7L4 8.5"/><path d="M4 4v4.5h4.5M12 8v4.5l3 2"/>',
  clear: '<path d="M6 6l12 12M18 6 6 18"/>',
};
const svgEl = (name) => {
  const wrap = document.createElement('span');
  wrap.innerHTML = `<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">${SVG[name]}</svg>`;
  return wrap.firstChild;
};

let cachedIndex = null;

function harvest(i18n) {
  if (cachedIndex) return cachedIndex;
  const byKey = new Map();
  let order = 0;
  const here = keyOf(window.location.href);

  function keyOf(href) {
    try {
      const u = new URL(href, window.location.href);
      if (u.protocol !== 'http:' && u.protocol !== 'https:') return u.href.toLowerCase();
      let path = u.pathname;
      try { path = decodeURI(path); } catch { /* keep raw */ }
      return (u.origin + path.replace(/\/+$/, '')).toLowerCase();
    } catch { return String(href); }
  }
  const textOf = (a) => [...a.childNodes].filter((n) => n.nodeType === 3).map((n) => n.textContent).join(' ').replace(/\s+/g, ' ').trim();
  const clean = (s) => String(s || '').replace(/[↗↖→←]/g, '').replace(/\s+/g, ' ').trim();

  const add = (href, label, opts = {}) => {
    label = clean(label);
    if (!href || !label || /^(javascript:|#)/i.test(href) || /^(tel|mailto):-?$/i.test(href) || href.endsWith('/-')) return;
    const { group = 'pages', desc = '', icon = null, quick = false } = opts;
    const key = keyOf(href);
    const prev = byKey.get(key);
    if (prev) {
      if (label !== prev.label && !prev.aliases.includes(label)) prev.aliases.push(label);
      if (!prev.desc && desc) prev.desc = clean(desc);
      if (GROUP_RANK[group] < GROUP_RANK[prev.group]) prev.group = group;
      if (!prev.icon && icon) prev.icon = icon;
      prev.quick = prev.quick || quick;
      return;
    }
    let external = false;
    let tel = false;
    try {
      const u = new URL(href, window.location.href);
      tel = u.protocol === 'tel:';
      external = !tel && u.origin !== window.location.origin;
    } catch { /* ignore */ }
    byKey.set(key, { key, href, label, desc: clean(desc), group, icon, quick, external, tel, aliases: [], order: order++, here: key === here });
  };
  const iconOf = (a) => {
    const svg = a.querySelector('svg');
    if (!svg) return null;
    const copy = svg.cloneNode(true);
    copy.removeAttribute('class');
    copy.setAttribute('aria-hidden', 'true');
    copy.setAttribute('focusable', 'false');
    return copy;
  };

  // 1. Header: home link, mega panels, contact CTA.
  document.querySelectorAll('.cx-nav__list > a.cx-link').forEach((a) => add(a.href, a.querySelector('.cx-roll')?.dataset.text || a.textContent, { group: 'pages', quick: true }));
  document.querySelectorAll('.cx-panel[data-cx-group]').forEach((panel) => {
    panel.querySelectorAll('a[href]').forEach((a) => add(a.href, textOf(a), { group: panel.dataset.cxGroup }));
  });
  const cta = document.querySelector('.cx-actions .cx-cta');
  if (cta) add(cta.href, cta.querySelector('.cx-roll')?.dataset.text || cta.textContent, { group: 'contact', quick: true });

  // 2. Cord Assistant: shortcuts, descriptions and icons for every section.
  document.querySelectorAll('#cord-concierge [data-cc-view]').forEach((view) => {
    const id = view.dataset.ccView;
    const group = GROUP_RANK[id] !== undefined ? id : 'pages';
    view.querySelectorAll('a[data-cc-link]').forEach((a) => {
      const label = a.querySelector('[data-cc-label]')?.textContent || a.textContent;
      const desc = a.querySelector('small, .cc-tile__desc')?.textContent || '';
      add(a.href, label, { group, desc, icon: iconOf(a), quick: id === 'home' && a.classList.contains('cc-tile') });
    });
  });
  document.querySelectorAll('#cord-concierge .cc-cta[href]').forEach((a) => add(a.href, a.querySelector('[data-cc-label]')?.textContent || a.textContent, { group: 'contact', icon: iconOf(a) }));
  document.querySelectorAll('#cord-concierge .cc-act[href]').forEach((a) => {
    const fa = a.querySelector('i.fab');
    add(a.href, a.getAttribute('aria-label') || a.title, { group: 'contact', icon: fa ? fa.cloneNode(true) : iconOf(a) });
  });

  // 3. Footer links and 4. the strip (sister sites, phone).
  document.querySelectorAll('.agency-footer__nav a[href]').forEach((a) => {
    const label = textOf(a) || a.querySelector('img')?.alt || '';
    add(a.href, label, { group: a.target === '_blank' ? 'elsewhere' : 'pages' });
  });
  document.querySelectorAll('.cx-strip__links a[href]').forEach((a) => add(a.href, textOf(a), { group: 'elsewhere' }));
  const phone = document.querySelector('.cx-strip__phone');
  if (phone) add(phone.href, `${i18n.call} ${phone.querySelector('strong')?.textContent || ''}`, { group: 'contact' });

  const items = [...byKey.values()];
  items.forEach((item) => {
    if (!item.icon) item.icon = item.tel ? 'phone' : item.external ? 'out' : 'page';
    let slug = '';
    try { slug = decodeURIComponent(new URL(item.href, window.location.href).pathname); } catch { /* ignore */ }
    item.fl = fold(item.label);
    item.fa = fold(item.aliases.join(' ')).text;
    item.fd = fold(item.desc).text;
    item.fk = fold(slug).text;
    item.fg = fold(i18n.groups[item.group] || '').text;
  });
  cachedIndex = items;
  return items;
}

/* ------------------------------------------------------------------ recent searches */
const RECENT_KEY = `cord-search-recent-${html.lang === 'ar' ? 'ar' : 'en'}`;
function readRecent() {
  try {
    const list = JSON.parse(window.localStorage.getItem(RECENT_KEY) || '[]');
    return Array.isArray(list) ? list.filter((s) => typeof s === 'string' && s.trim()).slice(0, 5) : [];
  } catch { return []; }
}
function pushRecent(query) {
  const q = String(query || '').replace(/\s+/g, ' ').trim().slice(0, 80);
  if (q.length < 2) return;
  try {
    const list = [q, ...readRecent().filter((s) => s.toLowerCase() !== q.toLowerCase())].slice(0, 5);
    window.localStorage.setItem(RECENT_KEY, JSON.stringify(list));
  } catch { /* storage unavailable */ }
}
function clearRecent() {
  try { window.localStorage.removeItem(RECENT_KEY); } catch { /* storage unavailable */ }
}

function readI18n(root) {
  try { return JSON.parse(root.querySelector('[data-finder-i18n]')?.textContent || '{}'); } catch { return {}; }
}
const plural = (i18n, n) => {
  const key = n === 0 ? 'zero' : n === 1 ? 'one' : n === 2 ? 'two' : n <= 10 ? 'few' : 'many';
  return String(i18n[key] || '{n}').replace('{n}', n);
};
const isTyping = (el) => el instanceof Element && !!el.closest('input, textarea, select, [contenteditable]:not([contenteditable="false"])');
const stripQuotes = (s) => String(s || '').replace(/['"]+/g, ' ').replace(/\s+/g, ' ').trim();

/* ------------------------------------------------------------------ palette */
function initFinder(finder, { reduced, finePointer }) {
  const i18n = readI18n(finder);
  i18n.groups = i18n.groups || {};
  const panel = finder.querySelector('[data-finder-panel]');
  const form = finder.querySelector('form');
  const input = form?.querySelector('input[name="q"]');
  const list = finder.querySelector('[data-finder-list]');
  const body = finder.querySelector('[data-finder-body]');
  const hl = finder.querySelector('[data-finder-hl]');
  const chips = finder.querySelector('[data-finder-chips]');
  const status = finder.querySelector('[data-finder-status]');
  const echo = finder.querySelector('[data-finder-echo]');
  if (!panel || !form || !input || !list || !body) return;

  let index = null;
  let options = [];
  let active = -1;
  let filter = 'all';
  let closing = false;
  let closeTimer = 0;
  let submitting = false;
  let returnFocus = null;
  let lastEcho = '';

  const groupName = (g) => i18n.groups[g] || g;

  const setActive = (i, { scroll = true } = {}) => {
    if (options[active]) options[active].setAttribute('aria-selected', 'false');
    active = options[i] ? i : -1;
    const el = options[active];
    if (!el) {
      input.removeAttribute('aria-activedescendant');
      hl?.classList.remove('is-on');
      return;
    }
    el.setAttribute('aria-selected', 'true');
    input.setAttribute('aria-activedescendant', el.id);
    const top = el.offsetTop;
    const height = el.offsetHeight;
    if (hl) {
      hl.style.transform = `translateY(${top}px)`;
      hl.style.height = `${height}px`;
      hl.classList.add('is-on');
    }
    if (scroll) {
      const view = body.scrollTop;
      if (top < view + 6) body.scrollTop = Math.max(0, top - 40);
      else if (top + height > view + body.clientHeight - 6) body.scrollTop = top + height - body.clientHeight + 10;
    }
  };

  const makeOption = (tag, cls) => {
    const el = document.createElement(tag);
    el.className = cls;
    el.id = `cx-opt-${options.length}`;
    el.setAttribute('role', 'option');
    el.setAttribute('aria-selected', 'false');
    el.tabIndex = -1;
    el.style.setProperty('--i', String(Math.min(options.length, 14)));
    options.push(el);
    return el;
  };
  const fill = (el, { icon, label, ranges, meta, go }) => {
    const ico = document.createElement('span');
    ico.className = 'cx-opt__ico';
    if (typeof icon === 'string') ico.append(svgEl(icon));
    else if (icon) ico.append(icon.cloneNode(true));
    const text = document.createElement('span');
    text.className = 'cx-opt__text';
    const lab = document.createElement('span');
    lab.className = 'cx-opt__label';
    highlight(lab, label, ranges);
    text.append(lab);
    if (meta) {
      const m = document.createElement('span');
      m.className = 'cx-opt__meta';
      if (meta instanceof Node) m.append(meta);
      else m.textContent = meta;
      text.append(m);
    }
    const arrow = document.createElement('span');
    arrow.className = 'cx-opt__go';
    arrow.setAttribute('aria-hidden', 'true');
    arrow.textContent = go || '→';
    el.append(ico, text, arrow);
  };
  const metaFor = (item) => {
    const parts = [];
    if (item.here) {
      const em = document.createElement('em');
      em.textContent = i18n.here;
      const frag = document.createDocumentFragment();
      frag.append(em, ` · ${groupName(item.group)}`);
      return frag;
    }
    parts.push(item.desc || groupName(item.group));
    if (item.external) parts.push(i18n.external);
    return parts.join(' · ');
  };
  const itemOption = (item, ranges) => {
    const a = makeOption('a', 'cx-opt');
    a.href = item.href;
    if (item.external) { a.target = '_blank'; a.rel = 'noopener nofollow'; }
    if (item.tel) a.rel = 'nofollow';
    fill(a, { icon: item.icon, label: item.label, ranges, meta: metaFor(item), go: item.external ? '↗' : '→' });
    return a;
  };
  const groupBlock = (title, key) => {
    const g = document.createElement('div');
    g.setAttribute('role', 'group');
    const h = document.createElement('div');
    h.className = 'cx-finder__gh';
    h.id = `cx-gh-${key}`;
    h.setAttribute('role', 'presentation');
    h.textContent = title;
    g.setAttribute('aria-labelledby', h.id);
    g.append(h);
    list.append(g);
    return g;
  };

  const renderChips = (counts, total) => {
    if (!chips) return;
    const groups = Object.keys(GROUP_RANK).filter((g) => index.some((item) => item.group === g));
    if (!chips.childElementCount) {
      ['all', ...groups].forEach((g) => {
        const b = document.createElement('button');
        b.type = 'button';
        b.className = 'cx-chip';
        b.dataset.filter = g;
        const label = document.createElement('span');
        label.textContent = g === 'all' ? i18n.all : groupName(g);
        const count = document.createElement('b');
        b.append(label, count);
        chips.append(b);
      });
    }
    chips.querySelectorAll('.cx-chip').forEach((b) => {
      const g = b.dataset.filter;
      const n = g === 'all' ? total : counts[g] || 0;
      b.setAttribute('aria-pressed', String(g === filter));
      b.querySelector('b').textContent = String(n);
      b.classList.toggle('is-empty', n === 0);
    });
  };
  // Fade the far edge of the chip row while more chips are hidden past it.
  const syncChipEdge = () => {
    if (!chips) return;
    const room = chips.scrollWidth - chips.clientWidth;
    chips.classList.toggle('is-overflowing', room > 2);
    chips.classList.toggle('is-at-end', room > 2 && Math.abs(chips.scrollLeft) >= room - 2);
  };
  chips?.addEventListener('scroll', syncChipEdge, { passive: true });

  const render = (fresh = false) => {
    if (!index) index = harvest(i18n);
    const q = input.value.replace(/\s+/g, ' ').trim();
    list.textContent = '';
    options = [];
    active = -1;
    list.classList.toggle('is-fresh', fresh && !reduced);

    const matches = q ? runSearch(index, q) : index.map((item) => ({ item, score: 0, ranges: [] }));
    const counts = {};
    matches.forEach(({ item }) => { counts[item.group] = (counts[item.group] || 0) + 1; });
    renderChips(counts, matches.length);
    const shown = filter === 'all' ? matches : matches.filter(({ item }) => item.group === filter);

    if (!q && filter === 'all') {
      const recent = readRecent();
      if (recent.length) {
        const g = groupBlock(i18n.groups.recent, 'recent');
        recent.forEach((s) => {
          const el = makeOption('div', 'cx-opt cx-opt--recent');
          el.dataset.recent = s;
          fill(el, { icon: 'history', label: s, go: '↵' });
          g.append(el);
        });
        const clr = makeOption('div', 'cx-opt cx-opt--clear');
        clr.dataset.action = 'clear';
        fill(clr, { icon: 'clear', label: i18n.clear, go: ' ' });
        g.append(clr);
      }
      const quick = index.filter((item) => item.quick && !item.here).slice(0, 7);
      if (quick.length) {
        const g = groupBlock(i18n.groups.quick, 'quick');
        quick.forEach((item) => g.append(itemOption(item, [])));
      }
    } else {
      // Group the hits, best group first, best hit first inside each group.
      const groups = new Map();
      shown.slice(0, 60).forEach((hit) => {
        if (!groups.has(hit.item.group)) groups.set(hit.item.group, []);
        groups.get(hit.item.group).push(hit);
      });
      groups.forEach((hits, g) => {
        const block = groupBlock(groupName(g), g);
        hits.forEach(({ item, ranges }) => block.append(itemOption(item, ranges)));
      });
      if (q && !shown.length) {
        const p = document.createElement('p');
        p.className = 'cx-finder__empty';
        p.setAttribute('role', 'presentation');
        const [before, after = ''] = String(i18n.noMatch || '').split('{q}');
        const quote = document.createElement('q');
        quote.textContent = q;
        p.append(before, quote, after);
        list.append(p);
      }
    }

    if (q) {
      const g = groupBlock(i18n.groups.articles, 'articles');
      const act = makeOption('div', 'cx-opt cx-opt--action');
      act.dataset.action = 'submit';
      fill(act, { icon: 'search', label: String(i18n.searchNews || '').replace('{q}', q), meta: i18n.searchNewsHint, go: '↵' });
      g.append(act);
    }

    if (status) status.textContent = q ? plural(i18n, shown.length) : i18n.idle || '';
    if (fresh) syncChipEdge();
    if (hl) hl.classList.add('is-snap');
    setActive(q ? 0 : -1, { scroll: false });
    body.scrollTop = 0;
    if (hl) requestAnimationFrame(() => hl.classList.remove('is-snap'));

    const word = q || i18n.echo || '';
    if (echo && word !== lastEcho) {
      lastEcho = word;
      echo.textContent = word;
      fitEcho();
      if (!reduced && echo.animate) echo.animate([{ opacity: 0.25, transform: 'translateY(16px)' }, { opacity: 1, transform: 'none' }], { duration: 550, easing: 'cubic-bezier(.2,.8,.2,1)' });
    }
  };

  // Long queries shrink the outlined echo so the whole word stays inside the panel
  // (down to a floor; past it the CSS mask fades the trailing edge out).
  let echoFrame = 0;
  const fitEcho = () => {
    if (!echo || echoFrame) return;
    echoFrame = requestAnimationFrame(() => {
      echoFrame = 0;
      echo.style.removeProperty('--echo-scale');
      const room = echo.clientWidth;
      const need = echo.scrollWidth;
      const fit = room && need > room ? room / need : 1;
      if (fit < 1) echo.style.setProperty('--echo-scale', Math.max(0.42, fit).toFixed(3));
      echo.classList.toggle('is-clipped', fit < 0.42);
    });
  };

  const submitNews = () => {
    // The form's pattern refuses quotes ("what's"): drop them instead of failing validation.
    const q = stripQuotes(input.value);
    if (!q) return;
    input.value = q;
    submitting = true;
    try { form.requestSubmit ? form.requestSubmit() : form.submit(); } finally { submitting = false; }
  };

  const activate = (el, event) => {
    if (!el) { submitNews(); return; }
    if (el.dataset.action === 'submit') { submitNews(); return; }
    if (el.dataset.action === 'clear') { clearRecent(); render(); input.focus(); return; }
    if (el.dataset.recent) { input.value = el.dataset.recent; render(); input.focus(); return; }
    if (el.tagName !== 'A') return;
    pushRecent(input.value);
    if (event && (event.ctrlKey || event.metaKey) && !el.target) {
      window.open(el.href, '_blank', 'noopener');
      return;
    }
    if (!el.target && !el.href.startsWith('tel:')) el.classList.add('is-going');
    el.click();
  };

  /* ---- open / close */
  const assistantOpen = () => !!document.querySelector('.cord-concierge.is-open');
  const finish = (restoreFocus = true) => {
    clearTimeout(closeTimer);
    closing = false;
    finder.classList.remove('is-open', 'is-closing', 'is-searching');
    if (finder.open) finder.close();
    html.classList.remove('cx-finder-open');
    if (window.cordLenis && !html.classList.contains('cx-menu-open') && !assistantOpen()) window.cordLenis.start();
    if (restoreFocus) {
      // Back to the opener; when the palette was opened from the keyboard ("/") there is
      // none, so focus lands on the visible search trigger instead of a hidden chip.
      const visible = (el) => el instanceof HTMLElement && el !== document.body && document.contains(el) && el.getClientRects().length > 0;
      const target = visible(returnFocus) ? returnFocus : [...document.querySelectorAll('[data-cx-find]')].find(visible);
      target?.focus({ preventScroll: true });
    }
    returnFocus = null;
  };
  const close = ({ instant = false, restoreFocus = true } = {}) => {
    if (!finder.open || closing) return;
    if (instant || reduced) { finish(restoreFocus); return; }
    closing = true;
    finder.classList.remove('is-open');
    finder.classList.add('is-closing');
    closeTimer = setTimeout(() => finish(restoreFocus), 300);
  };
  const open = (trigger) => {
    if (finder.open) { input.focus(); return; }
    returnFocus = trigger instanceof HTMLElement ? trigger : document.activeElement;
    // One overlay at a time: the mobile menu and the Cord Assistant step aside first.
    if (html.classList.contains('cx-menu-open')) document.querySelector('[data-cx-burger]')?.click();
    if (assistantOpen()) document.querySelector('#cord-concierge [data-cc-close]')?.click();
    filter = 'all';
    finder.classList.remove('is-closing', 'is-searching', 'is-open');
    try { finder.showModal(); } catch { return; }
    html.classList.add('cx-finder-open');
    window.cordLenis?.stop();
    render(true);
    input.focus({ preventScroll: true });
    input.select();
    void finder.offsetWidth; // commit the start state so the entrance transitions run
    finder.classList.add('is-open');
  };

  document.addEventListener('click', (event) => {
    const trigger = event.target instanceof Element && event.target.closest('[data-cx-find]');
    if (!trigger) return;
    event.preventDefault();
    open(trigger);
  });
  // "/" opens the palette (Ctrl/⌘+K belongs to the Cord Assistant). The same physical key
  // types "ظ" on an Arabic layout, so that counts too; "?" (Shift+/) and other layouts'
  // characters on that key do not.
  document.addEventListener('keydown', (event) => {
    if (event.defaultPrevented || event.ctrlKey || event.metaKey || event.altKey || event.isComposing) return;
    if (event.key !== '/' && !(event.code === 'Slash' && !event.shiftKey && /^[\u0600-\u06FF]$/.test(event.key))) return;
    if (finder.open || isTyping(event.target) || assistantOpen()) return;
    event.preventDefault();
    open(null);
  });

  // The page behind stays put: only the results list (and the chip row) scroll while open.
  const guard = (event) => {
    if (!(event.target instanceof Element) || !event.target.closest('[data-finder-body], [data-finder-chips]')) event.preventDefault();
  };
  finder.addEventListener('wheel', guard, { passive: false });
  finder.addEventListener('touchmove', guard, { passive: false });

  finder.addEventListener('cancel', (event) => { event.preventDefault(); close(); });
  finder.addEventListener('close', () => { if (html.classList.contains('cx-finder-open')) finish(false); });
  finder.querySelectorAll('[data-finder-close]').forEach((el) => el.addEventListener('click', () => close()));

  finder.addEventListener('keydown', (event) => {
    const key = (event.key || '').toLowerCase();
    if ((event.ctrlKey || event.metaKey) && key === 'k') { close({ instant: true, restoreFocus: false }); return; } // hand over to the assistant
    if (event.key !== 'Tab') return;
    const focusables = [...finder.querySelectorAll('input, button, [href]')].filter((el) => el.tabIndex >= 0 && !el.closest('[role="listbox"]') && el.offsetParent !== null);
    if (!focusables.length) return;
    const first = focusables[0];
    const last = focusables[focusables.length - 1];
    if (event.shiftKey && document.activeElement === first) { event.preventDefault(); last.focus(); }
    else if (!event.shiftKey && document.activeElement === last) { event.preventDefault(); first.focus(); }
  });

  input.addEventListener('input', () => render());
  input.addEventListener('keydown', (event) => {
    if (event.isComposing || event.keyCode === 229) return;
    if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
      event.preventDefault();
      if (!options.length) return;
      const step = event.key === 'ArrowDown' ? 1 : -1;
      setActive(active < 0 ? (step > 0 ? 0 : options.length - 1) : (active + step + options.length) % options.length);
    } else if (event.key === 'Enter') {
      event.preventDefault();
      activate(options[active] || null, event);
    }
  });
  // A quote fails the pattern before any submit event: take the same path instead.
  input.addEventListener('invalid', (event) => {
    if (!/['"]/.test(input.value)) return;
    event.preventDefault();
    const el = options[active] || null;
    setTimeout(() => activate(el, null), 0); // after this submission attempt has unwound
  });
  // Implicit submissions (e.g. a phone keyboard's search key) go through the same path.
  form.addEventListener('submit', (event) => {
    if (!submitting) {
      event.preventDefault();
      activate(options[active] || null, null);
      return;
    }
    pushRecent(input.value);
    finder.classList.add('is-searching');
    const act = list.querySelector('[data-action="submit"] .cx-opt__label');
    if (act && i18n.searching) act.textContent = i18n.searching;
  });

  list.addEventListener('click', (event) => {
    const el = event.target instanceof Element && event.target.closest('.cx-opt');
    if (!el) return;
    if (el.tagName === 'A') {
      if (event.ctrlKey || event.metaKey || event.shiftKey || event.button !== 0) return;
      pushRecent(input.value);
      if (!el.target && !el.href.startsWith('tel:')) el.classList.add('is-going');
      return;
    }
    event.preventDefault();
    activate(el, event);
  });
  list.addEventListener('pointermove', (event) => {
    if (event.pointerType === 'touch') return;
    const el = event.target instanceof Element && event.target.closest('.cx-opt');
    const i = el ? options.indexOf(el) : -1;
    if (i >= 0 && i !== active) setActive(i, { scroll: false });
  });

  chips?.addEventListener('click', (event) => {
    const chip = event.target instanceof Element && event.target.closest('.cx-chip');
    if (!chip) return;
    filter = chip.dataset.filter || 'all';
    render(true);
    if (event.detail) input.focus({ preventScroll: true }); // pointer: keep typing; keyboard: stay on the chip
  });

  // A copper glow follows the pointer across the panel.
  if (finePointer && !reduced) {
    let frame = 0;
    let px = 0;
    let py = 0;
    panel.addEventListener('pointermove', (event) => {
      px = event.clientX;
      py = event.clientY;
      if (frame) return;
      frame = requestAnimationFrame(() => {
        frame = 0;
        const r = panel.getBoundingClientRect();
        panel.style.setProperty('--mx', `${Math.round(px - r.left)}px`);
        panel.style.setProperty('--my', `${Math.round(py - r.top)}px`);
      });
    });
  }

  // Back/forward cache: come back to the page, not to a half-finished search.
  window.addEventListener('pageshow', (event) => {
    if (!event.persisted) return;
    list.querySelectorAll('.is-going').forEach((el) => el.classList.remove('is-going'));
    if (finder.open) finish(false);
  });

  window.cordSearch = { open, close };
}

/* ------------------------------------------------------------------ strip clocks
   touches.js fills [data-omap-clock]; keep the strip honest if it ever stops doing so. */
function initStripClocks() {
  const clocks = [...document.querySelectorAll('.cx-strip [data-omap-clock]')];
  if (!clocks.length || typeof Intl === 'undefined') return;
  setTimeout(() => {
    if (clocks.every((node) => node.textContent.trim() !== '--:--')) return;
    const tick = () => {
      const now = new Date();
      clocks.forEach((node) => {
        try {
          node.textContent = new Intl.DateTimeFormat('en-GB', { timeZone: node.dataset.omapClock, hour: '2-digit', minute: '2-digit', hourCycle: 'h23' }).format(now);
        } catch { /* unknown zone */ }
      });
      setTimeout(tick, 60000 - (now.getSeconds() * 1000 + now.getMilliseconds()) + 50);
    };
    tick();
  }, 3000);
}

/* ------------------------------------------------------------------ strip hints
   The strip's search field cycles through real page names from the nav ("Try “SEO”"),
   only while it is on screen and the tab is visible. */
function initStripHints({ reduced }) {
  const btn = document.querySelector('.cx-strip__find[data-try]');
  const text = btn?.querySelector('.cx-strip__find-text');
  if (reduced || !btn || !text || !('IntersectionObserver' in window)) return;
  const names = [...document.querySelectorAll('.cx-panel[data-cx-group="services"] a, .cx-panel[data-cx-group="work"] a')]
    .map((a) => [...a.childNodes].filter((n) => n.nodeType === 3).map((n) => n.textContent).join(' ').replace(/\s+/g, ' ').trim())
    .filter((s) => s && s.length <= 22);
  const unique = [...new Set(names)].slice(0, 8);
  if (unique.length < 2) return;
  const phrases = [text.textContent.trim(), ...unique.map((s) => btn.dataset.try.replace('{q}', s))];
  let k = 0;
  let timer = 0;
  let visible = false;
  const swap = () => {
    k = (k + 1) % phrases.length;
    text.classList.add('is-out');
    setTimeout(() => {
      text.textContent = phrases[k];
      text.classList.remove('is-out');
    }, 270);
  };
  const sync = () => {
    clearInterval(timer);
    timer = visible && !document.hidden ? setInterval(swap, 3400) : 0;
  };
  new IntersectionObserver(([entry]) => { visible = entry.isIntersecting; sync(); }).observe(btn);
  document.addEventListener('visibilitychange', sync);
}

/* ------------------------------------------------------------------ results page */
function initResultsPage(root, { reduced, rtl, finePointer }) {
  const query = (root.dataset.query || '').trim();
  const hero = root.querySelector('.sr-hero');

  // The outlined total counts up from zero as the hero arrives (same width all the way).
  const countEl = root.querySelector('.sr-count b');
  const total = countEl ? parseInt(countEl.textContent, 10) : 0;
  const countUp = () => {
    if (!countEl || !(total > 1)) return;
    const digits = Math.max(2, String(total).length);
    const show = (n) => { countEl.textContent = String(n).padStart(digits, '0'); };
    const duration = Math.min(1500, 600 + total * 45);
    let t0 = 0;
    const tick = (now) => {
      if (!t0) t0 = now;
      const p = Math.min(1, (now - t0) / duration);
      show(Math.round(total * (1 - (1 - p) ** 3)));
      if (p < 1) requestAnimationFrame(tick);
    };
    show(0);
    setTimeout(() => requestAnimationFrame(tick), 380);
  };

  // Hero entrance (CSS, keyed on .sr-go): right away on later pages, after the loader on a first visit.
  if (!reduced) {
    const go = () => { root.classList.add('sr-go'); countUp(); };
    if (html.classList.contains('cord-seen') || !document.getElementById('cordLoader')) go();
    else window.addEventListener('cord:loaded', go, { once: true });
  }

  // A copper-lit patch of the hero grid follows the pointer.
  if (hero && finePointer && !reduced) {
    let frame = 0;
    let px = 0;
    let py = 0;
    hero.addEventListener('pointermove', (event) => {
      px = event.clientX;
      py = event.clientY;
      if (frame) return;
      frame = requestAnimationFrame(() => {
        frame = 0;
        const r = hero.getBoundingClientRect();
        hero.style.setProperty('--px', `${Math.round(px - r.left)}px`);
        hero.style.setProperty('--py', `${Math.round(py - r.top)}px`);
        hero.classList.add('is-lit');
      });
    });
    hero.addEventListener('pointerleave', () => hero.classList.remove('is-lit'));
  }

  // Pages on the site that match the same query (instant, client-side).
  const pagesBox = root.querySelector('[data-sr-pages]');
  const pagesList = root.querySelector('[data-sr-pages-list]');
  const finder = document.querySelector('[data-cx-finder]');
  if (query && pagesBox && pagesList) {
    const i18n = finder ? readI18n(finder) : {};
    i18n.groups = i18n.groups || {};
    const hits = runSearch(harvest(i18n), query).filter(({ item }) => !item.tel).slice(0, 6);
    hits.forEach(({ item, ranges }, k) => {
      const a = document.createElement('a');
      a.className = 'sr-page-link';
      a.href = item.href;
      a.style.setProperty('--k', String(k));
      if (item.external) { a.target = '_blank'; a.rel = 'noopener nofollow'; }
      const meta = document.createElement('small');
      meta.textContent = i18n.groups[item.group] || '';
      const label = document.createElement('span');
      highlight(label, item.label, ranges);
      const go = document.createElement('i');
      go.setAttribute('aria-hidden', 'true');
      go.textContent = item.external ? '↗' : '→';
      a.append(meta, label, go);
      a.addEventListener('click', () => pushRecent(query));
      pagesList.append(a);
    });
    if (hits.length) pagesBox.hidden = false;
  }

  // Refine form: remember the query and show progress while the POST is on its way.
  root.querySelectorAll('[data-sr-form]').forEach((form) => {
    const field = form.querySelector('input[name="q"]');
    // Quotes fail the field's pattern with a cryptic browser bubble: drop them and go on.
    field?.addEventListener('invalid', (event) => {
      if (!/['"]/.test(field.value)) return;
      event.preventDefault();
      field.value = stripQuotes(field.value);
      // Resubmit after this submission attempt has unwound (a nested one is ignored).
      if (field.value) setTimeout(() => form.requestSubmit(), 0);
    });
    form.addEventListener('submit', () => {
      pushRecent(form.querySelector('input[name="q"]')?.value);
      form.classList.add('is-searching');
    });
  });
  window.addEventListener('pageshow', (event) => {
    if (event.persisted) root.querySelectorAll('[data-sr-form].is-searching').forEach((f) => f.classList.remove('is-searching'));
  });
  if (query) pushRecent(query);

  // Cards rise in as they enter the viewport.
  const cards = [...root.querySelectorAll('[data-sr-reveal]')];
  if (reduced || !('IntersectionObserver' in window)) {
    cards.forEach((card) => card.classList.add('is-in'));
  } else {
    root.classList.add('sr-animate');
    const io = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (!entry.isIntersecting) return;
        entry.target.classList.add('is-in');
        io.unobserve(entry.target);
      });
    }, { rootMargin: '0px 0px -8% 0px' });
    cards.forEach((card) => io.observe(card));
  }

  // The outlined query marquee only runs while it is on screen, and scrolling whips it
  // along: speed and lean follow the scroll velocity, then ease back to the idle drift.
  const marquee = root.querySelector('[data-sr-marquee]');
  if (marquee && !reduced && 'IntersectionObserver' in window) {
    let visible = true;
    const io = new IntersectionObserver(([entry]) => {
      visible = entry.isIntersecting;
      marquee.classList.toggle('is-paused', !visible);
    });
    io.observe(marquee);

    const track = marquee.querySelector('.sr-marquee__track');
    if (track && typeof track.getAnimations === 'function') {
      let rate = 1;
      let target = 1;
      let raf = 0;
      let idle = 0;
      const lean = rtl ? -1.5 : 1.5;
      const step = () => {
        raf = 0;
        rate += (target - rate) * 0.14;
        if (Math.abs(target - rate) < 0.02) rate = target;
        const anim = track.getAnimations()[0];
        if (anim) anim.playbackRate = rate;
        marquee.style.setProperty('--sr-lean', `${((rate - 1) * lean).toFixed(2)}deg`);
        if (rate !== target) raf = requestAnimationFrame(step);
      };
      const kick = (velocity) => {
        if (!visible) return;
        target = Math.min(6, 1 + Math.abs(velocity) * 0.22);
        clearTimeout(idle);
        idle = setTimeout(() => {
          target = 1;
          if (!raf) raf = requestAnimationFrame(step);
        }, 140);
        if (!raf) raf = requestAnimationFrame(step);
      };
      if (window.cordLenis && typeof window.cordLenis.on === 'function') {
        window.cordLenis.on('scroll', (lenis) => kick(lenis.velocity || 0));
      } else {
        let lastY = window.scrollY;
        window.addEventListener('scroll', () => {
          const y = window.scrollY;
          kick((y - lastY) / 2);
          lastY = y;
        }, { passive: true });
      }
    }
  }
}

export function initHeaderSearch({ reduced, rtl, finePointer, isMobile } = {}) {
  const finder = document.querySelector('[data-cx-finder]');
  if (finder && typeof finder.showModal === 'function') initFinder(finder, { reduced, rtl, finePointer, isMobile });
  initStripClocks();
  initStripHints({ reduced });
  const results = document.querySelector('[data-sr-page]');
  if (results) initResultsPage(results, { reduced, rtl, finePointer });
}
