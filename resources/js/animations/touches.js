import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

// Sitewide creative touches: the "signal thread" scroll indicator, the office
// map deck, live clocks, footer kinetics, copy-to-clipboard, press echo and a
// small easter egg. Everything is RTL-aware and reduced-motion safe.

const COPY = {
  copied: ['Copied', 'تم النسخ'],
  copyFail: ['Copy failed, please select it manually', 'تعذّر النسخ، يرجى تحديده يدويًا'],
  signal: ['Communicate · Globalize', 'التواصل · العولمة'],
  original: ['Original colors', 'الألوان الأصلية'],
  brand: ['Brand colors', 'ألوان العلامة'],
};
let lang = 0;
const t = (key) => COPY[key][lang];

const inView = (element, callback, rootMargin = '0px') => {
  if (!('IntersectionObserver' in window)) { callback(true); return null; }
  const observer = new IntersectionObserver(([entry]) => callback(entry.isIntersecting), { rootMargin });
  observer.observe(element);
  return observer;
};

/* ------------------------------------------------------------------ toast */
let toastEl = null;
let toastTimer = 0;
function toast(title, detail = '', tone = 'ok') {
  const fresh = !toastEl;
  if (fresh) {
    toastEl = document.createElement('div');
    toastEl.className = 'ct-toast';
    toastEl.setAttribute('role', 'status');
    toastEl.setAttribute('aria-live', 'polite');
    toastEl.innerHTML = '<i aria-hidden="true"></i><b></b><span></span>';
    document.body.appendChild(toastEl);
  }
  const show = () => {
    toastEl.dataset.tone = tone;
    toastEl.querySelector('b').textContent = title;
    toastEl.querySelector('span').textContent = detail;
    toastEl.classList.remove('is-visible');
    requestAnimationFrame(() => requestAnimationFrame(() => toastEl.classList.add('is-visible')));
  };
  // A live region only announces changes made after it is in the tree.
  if (fresh) requestAnimationFrame(show); else show();
  clearTimeout(toastTimer);
  toastTimer = setTimeout(() => toastEl.classList.remove('is-visible'), 2600);
}

/* -------------------------------------------------------------- clipboard */
async function writeClipboard(text) {
  try {
    if (navigator.clipboard && window.isSecureContext) {
      await navigator.clipboard.writeText(text);
      return true;
    }
  } catch { /* fall back below */ }
  const area = document.createElement('textarea');
  area.value = text;
  area.setAttribute('readonly', '');
  area.style.cssText = 'position:fixed;top:0;left:0;opacity:0;pointer-events:none';
  document.body.appendChild(area);
  area.select();
  let ok = false;
  try { ok = document.execCommand('copy'); } catch { ok = false; }
  area.remove();
  return ok;
}

function initCopy() {
  document.addEventListener('click', async (event) => {
    // Buttons only: the portfolio palette keeps its own copy label in a container's data-copy.
    const button = event.target instanceof Element ? event.target.closest('button[data-copy]') : null;
    const text = button?.dataset.copy?.trim();
    if (!text) return;
    const ok = await writeClipboard(text);
    if (ok) {
      button.classList.add('is-copied');
      setTimeout(() => button.classList.remove('is-copied'), 1600);
    }
    toast(ok ? t('copied') : t('copyFail'), ok ? text : '', ok ? 'ok' : 'warn');
  });
}

/* ----------------------------------------------------------------- clocks */
const formatters = new Map();
let refreshClocks = () => {};
function clockText(tz, format, date) {
  const key = `${tz}|${format}`;
  if (!formatters.has(key)) {
    formatters.set(key, new Intl.DateTimeFormat('en-GB', {
      timeZone: tz, hour: '2-digit', minute: '2-digit', hourCycle: 'h23',
      ...(format === 'long' ? { second: '2-digit' } : {}),
    }));
  }
  return formatters.get(key).format(date);
}

function zoneParts(tz, date) {
  const parts = new Intl.DateTimeFormat('en-US', {
    timeZone: tz, hourCycle: 'h23', year: 'numeric', month: 'numeric', day: 'numeric', hour: 'numeric', minute: 'numeric',
  }).formatToParts(date);
  const get = (type) => Number(parts.find((part) => part.type === type)?.value || 0);
  const asUtc = Date.UTC(get('year'), get('month') - 1, get('day'), get('hour') % 24, get('minute'));
  return { offset: Math.round((asUtc - Math.floor(date.getTime() / 60000) * 60000) / 60000), hour: get('hour') % 24 };
}

const zoneLabel = (minutes) => {
  const abs = Math.abs(minutes);
  const rest = abs % 60;
  return `UTC${minutes < 0 ? '−' : '+'}${Math.floor(abs / 60)}${rest ? `:${String(rest).padStart(2, '0')}` : ''}`;
};

function gapLabel(hours) {
  if (!lang) return `${hours}h apart`;
  if (hours === 1) return 'فارق ساعة';
  if (hours === 2) return 'فارق ساعتين';
  return `فارق ${hours} ${hours <= 10 ? 'ساعات' : 'ساعة'}`;
}

function initClocks() {
  const clocks = [...document.querySelectorAll('[data-omap-clock]')];
  if (!clocks.length) return;
  const visible = new Set();
  let timer = 0;
  let minuteStamp = -1;

  const renderMinute = (date) => {
    const zones = {};
    const zoneOf = (tz) => { zones[tz] ||= zoneParts(tz, date); return zones[tz]; };
    document.querySelectorAll('[data-omap-zone]').forEach((node) => { node.textContent = zoneLabel(zoneOf(node.dataset.omapZone).offset); });
    document.querySelectorAll('[data-omap-sky]').forEach((node) => {
      const { hour } = zoneOf(node.dataset.omapSky);
      node.classList.toggle('is-night', hour < 6 || hour >= 18);
    });
    document.querySelectorAll('[data-omap]').forEach((root) => {
      const gap = root.querySelector('[data-omap-gap]');
      if (gap) gap.textContent = gapLabel(Math.round(Math.abs(zoneOf('Africa/Cairo').offset - zoneOf('America/New_York').offset) / 60));
      const active = root.querySelector('[data-omap-tab].is-active');
      const zone = root.querySelector('[data-omap-zone-active]');
      const tz = active && root.querySelector(`[data-omap-panel="${active.dataset.omapTab}"] [data-omap-zone]`)?.dataset.omapZone;
      if (zone && tz) zone.textContent = zoneLabel(zoneOf(tz).offset);
    });
  };

  const render = (all) => {
    const now = new Date();
    clocks.forEach((node) => {
      if (!all && !visible.has(node)) return;
      try {
        const text = clockText(node.dataset.omapClock, node.dataset.format, now);
        if (node.textContent !== text) node.textContent = text;
      } catch { node.textContent = ''; }
    });
    const stamp = Math.floor(now.getTime() / 60000);
    if (stamp !== minuteStamp) { minuteStamp = stamp; renderMinute(now); }
  };

  const schedule = () => {
    const run = !document.hidden && visible.size > 0;
    if (run && !timer) timer = setInterval(() => render(false), 1000);
    if (!run && timer) { clearInterval(timer); timer = 0; }
  };

  render(true);
  refreshClocks = () => { minuteStamp = -1; render(true); };
  if (!('IntersectionObserver' in window)) { clocks.forEach((node) => visible.add(node)); schedule(); return; }
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(({ target, isIntersecting }) => (isIntersecting ? visible.add(target) : visible.delete(target)));
    schedule();
  });
  clocks.forEach((node) => observer.observe(node));
  document.addEventListener('visibilitychange', () => { if (!document.hidden) render(true); schedule(); });
}

/* ------------------------------------------------------------- office map */
function initOfficeMap({ reduced, rtl }) {
  document.querySelectorAll('[data-omap]').forEach((root) => {
    if (root.dataset.omapReady) return;
    root.dataset.omapReady = '1';
    const tabs = [...root.querySelectorAll('[data-omap-tab]')];
    const panels = [...root.querySelectorAll('[data-omap-panel]')];
    const frames = [...root.querySelectorAll('[data-omap-frame]')];
    const nodes = [...root.querySelectorAll('[data-omap-node]')];
    const tablist = root.querySelector('.omap__tabs');
    const ink = root.querySelector('.omap__ink');
    const view = root.querySelector('.omap__view');
    const stage = root.querySelector('[data-omap-stage]');
    const cityLabel = root.querySelector('[data-omap-stage-city]');
    const readout = root.querySelector('[data-omap-readout]');
    const tint = root.querySelector('[data-omap-tint]');
    const arc = root.querySelector('.omap__arc');
    let active = tabs[0]?.dataset.omapTab;
    let wantsMap = false;
    if (!active || !view) return;

    const syncReady = () => {
      view.classList.toggle('is-ready', frames.some((frame) => frame.dataset.omapFrame === active && frame.classList.contains('is-loaded')));
    };
    const loadFrame = (key) => {
      const frame = frames.find((item) => item.dataset.omapFrame === key);
      if (!frame || frame.getAttribute('src') || !frame.dataset.src) return;
      view.classList.add('is-loading');
      frame.addEventListener('load', () => {
        frame.classList.add('is-loaded');
        view.classList.remove('is-loading');
        syncReady();
      }, { once: true });
      frame.setAttribute('src', frame.dataset.src);
    };
    const requestMap = () => {
      wantsMap = true;
      root.classList.add('wants-map');
      loadFrame(active);
    };

    const moveInk = () => {
      const tab = tabs.find((item) => item.dataset.omapTab === active);
      if (!tab || !ink) return;
      ink.style.width = `${tab.offsetWidth}px`;
      ink.style.height = `${tab.offsetHeight}px`;
      ink.style.transform = `translate3d(${tab.offsetLeft}px, ${tab.offsetTop}px, 0)`;
    };

    const select = (key, { focus = false } = {}) => {
      if (!key || key === active) return;
      active = key;
      root.dataset.office = key;
      const tab = tabs.find((item) => item.dataset.omapTab === key);
      tabs.forEach((item) => {
        const on = item === tab;
        item.classList.toggle('is-active', on);
        item.setAttribute('aria-selected', String(on));
        item.tabIndex = on ? 0 : -1;
      });
      if (focus) tab?.focus();
      nodes.forEach((node) => node.classList.toggle('is-active', node.dataset.omapNode === key));
      panels.forEach((panel) => {
        const on = panel.dataset.omapPanel === key;
        panel.hidden = !on;
        panel.classList.toggle('is-active', on);
        if (on && !reduced) {
          gsap.fromTo(panel.querySelectorAll('.omap__city span, .omap__clock, .omap__facts > div, .omap__actions'),
            { y: 22, autoAlpha: 0.001 },
            { y: 0, autoAlpha: 1, duration: 0.7, stagger: 0.06, ease: 'expo.out', clearProps: 'transform,opacity,visibility' });
        }
      });
      frames.forEach((frame) => frame.classList.toggle('is-active', frame.dataset.omapFrame === key));
      if (cityLabel && tab) cityLabel.textContent = tab.dataset.city;
      if (readout && tab) readout.textContent = tab.dataset.readout;
      if (wantsMap) loadFrame(key);
      syncReady();
      moveInk();
      refreshClocks();
      if (!reduced) {
        view.classList.remove('is-switching');
        requestAnimationFrame(() => view.classList.add('is-switching'));
      }
    };

    tabs.forEach((tab, index) => {
      tab.addEventListener('click', () => { select(tab.dataset.omapTab); if (!wantsMap) requestMap(); });
      tab.addEventListener('keydown', (event) => {
        const forward = rtl ? 'ArrowLeft' : 'ArrowRight';
        const back = rtl ? 'ArrowRight' : 'ArrowLeft';
        let next = -1;
        if (event.key === forward) next = (index + 1) % tabs.length;
        else if (event.key === back) next = (index - 1 + tabs.length) % tabs.length;
        else if (event.key === 'Home') next = 0;
        else if (event.key === 'End') next = tabs.length - 1;
        if (next < 0) return;
        event.preventDefault();
        select(tabs[next].dataset.omapTab, { focus: true });
      });
    });
    nodes.forEach((node) => node.addEventListener('click', () => select(node.dataset.omapNode)));
    view.querySelector('[data-omap-load]')?.addEventListener('click', requestMap);
    view.addEventListener('animationend', (event) => { if (event.target === view) view.classList.remove('is-switching'); });

    tint?.addEventListener('click', () => {
      const original = root.classList.toggle('is-original');
      tint.setAttribute('aria-pressed', String(original));
      const label = tint.querySelector('span');
      if (label) label.textContent = original ? t('brand') : t('original');
    });

    root.dataset.office = active;
    moveInk();
    if ('ResizeObserver' in window && tablist) new ResizeObserver(moveInk).observe(tablist);
    else window.addEventListener('resize', moveInk, { passive: true });

    // The Google embed is heavy: only fetch it once the deck is about to be seen.
    const lazy = inView(stage || view, (visible) => {
      if (!visible) return;
      requestMap();
      lazy?.disconnect();
    }, '320px 0px');

    // Decorative loops run only while the deck is on screen.
    if (reduced) arc?.pauseAnimations?.();
    inView(root, (visible) => {
      root.classList.toggle('is-inview', visible);
      if (!reduced && arc?.pauseAnimations) {
        if (visible) arc.unpauseAnimations(); else arc.pauseAnimations();
      }
    });

    if (!reduced) {
      root.classList.add('is-armed');
      const reveal = inView(root, (visible) => {
        if (!visible) return;
        root.classList.add('is-revealed');
        reveal?.disconnect();
      }, '0px 0px -18% 0px');
    }
  });
}

/* ---------------------------------------------------------- signal thread */
// A chapter index along the top edge. The floating scroll meter is the one global
// progress readout, so the thread does not repeat the scroll percentage: it marks
// each chapter of the page with a tick, and the copper line (with its comet head)
// steps from tick to tick as the reader enters a new chapter. Ticks show the
// chapter name on hover and jump to it on click. Hidden where there is nothing to
// index (fewer than two chapters, the homepage chapter rail, article reading mode).
function initScrollThread({ reduced, finePointer }) {
  if (document.querySelector('.cthread')) return;
  const thread = document.createElement('div');
  thread.className = 'cthread is-static';
  thread.setAttribute('aria-hidden', 'true');
  thread.innerHTML = '<div class="cthread__rail"><span class="cthread__fill"></span><span class="cthread__head"><i class="cthread__dot"></i></span></div><div class="cthread__ticks"></div><div class="cthread__tip"><b></b><span></span></div>';
  document.body.appendChild(thread);
  const head = thread.querySelector('.cthread__head');
  const ticksBox = thread.querySelector('.cthread__ticks');
  const tip = thread.querySelector('.cthread__tip');
  let chapters = [];
  let current = -2;
  let frame = 0;

  const collect = () => {
    const root = document.getElementById('page-content') || document.body;
    const blocks = [...root.querySelectorAll('section, header')].filter((element) => {
      if (element.parentElement?.closest('section')) return false;
      const heading = element.querySelector('h1, h2');
      return heading && heading.textContent.trim() && element.offsetHeight > 220;
    });
    const footer = document.querySelector('.agency-footer');
    if (footer) blocks.push(footer);
    ticksBox.textContent = '';
    current = -2;
    // The homepage chapter rail already indexes its sections.
    const railed = !!document.querySelector('.chapter-rail');
    chapters = railed || blocks.length < 3 ? [] : blocks.slice(0, 14).map((element, index) => {
      const label = (element.querySelector('h1, h2')?.textContent || '').replace(/\s+/g, ' ').trim();
      const tick = document.createElement('button');
      tick.type = 'button';
      tick.className = 'cthread__tick';
      tick.tabIndex = -1;
      tick.innerHTML = '<i></i>';
      ticksBox.appendChild(tick);
      const chapter = { element, tick, index, label: label.length > 56 ? `${label.slice(0, 54)}…` : label, top: 0, pos: 0 };
      tick.addEventListener('click', () => {
        if (window.cordLenis) window.cordLenis.scrollTo(element, { offset: -92, duration: 1.4 });
        else element.scrollIntoView({ behavior: reduced ? 'auto' : 'smooth', block: 'start' });
      });
      if (finePointer) {
        tick.addEventListener('pointerenter', () => showTip(chapter));
        tick.addEventListener('pointerleave', () => thread.classList.remove('is-tip'));
      }
      return chapter;
    });
  };

  const showTip = (chapter) => {
    tip.querySelector('b').textContent = `${String(chapter.index + 1).padStart(2, '0')} / ${String(chapters.length).padStart(2, '0')}`;
    tip.querySelector('span').textContent = chapter.label;
    const rect = chapter.tick.getBoundingClientRect();
    const tipWidth = tip.offsetWidth;
    const x = Math.min(window.innerWidth - tipWidth - 12, Math.max(12, rect.left + rect.width / 2 - tipWidth / 2));
    tip.style.transform = `translate3d(${x}px, 0, 0)`;
    thread.classList.add('is-tip');
  };

  // Steps the line to the chapter under the reading line (40% down the viewport).
  const paint = () => {
    frame = 0;
    if (!chapters.length) return;
    const line = window.scrollY + window.innerHeight * 0.4;
    let index = -1;
    chapters.forEach((chapter, i) => { if (chapter.top <= line) index = i; });
    thread.classList.toggle('is-visible', window.scrollY > 8);
    if (index === current) return;
    const forward = index > current;
    current = index;
    const pos = index < 0 ? 0 : chapters[index].pos;
    thread.style.setProperty('--p', pos.toFixed(4));
    head.style.setProperty('--x', pos.toFixed(4));
    thread.classList.toggle('is-complete', index === chapters.length - 1);
    chapters.forEach((chapter, i) => {
      const passed = i <= index;
      chapter.tick.classList.toggle('is-current', i === index);
      if (passed === chapter.tick.classList.contains('is-passed')) return;
      chapter.tick.classList.toggle('is-passed', passed);
      if (passed && forward && i === index && !reduced) {
        chapter.tick.classList.remove('is-flare');
        requestAnimationFrame(() => chapter.tick.classList.add('is-flare'));
      }
    });
  };
  const wake = () => { if (!frame) frame = requestAnimationFrame(paint); };

  const measure = () => {
    const max = Math.max(1, document.documentElement.scrollHeight - window.innerHeight);
    thread.classList.toggle('is-static', !chapters.length || max < 120);
    const scrollY = window.scrollY;
    // All reads first, then the writes.
    chapters.forEach((chapter) => { chapter.top = chapter.element.getBoundingClientRect().top + scrollY; });
    chapters.forEach((chapter) => {
      chapter.pos = Math.min(1, Math.max(0, chapter.top / max));
      chapter.tick.style.setProperty('--x', chapter.pos.toFixed(4));
    });
    current = -2;
    paint();
  };

  collect();
  measure();
  window.addEventListener('scroll', wake, { passive: true });
  ScrollTrigger.addEventListener('refresh', measure);
  window.addEventListener('load', () => { collect(); measure(); }, { once: true });
  if ('ResizeObserver' in window) {
    let pending = 0;
    new ResizeObserver(() => {
      if (pending) return;
      pending = requestAnimationFrame(() => { pending = 0; measure(); });
    }).observe(document.body);
  }

  // Rewinds (footer arrow, scroll meter) make the comet flare back home.
  document.addEventListener('click', (event) => {
    if (!(event.target instanceof Element) || !event.target.closest('.scroll-meter, .cf-top')) return;
    thread.classList.add('is-rewind');
    setTimeout(() => thread.classList.remove('is-rewind'), 1800);
  });
}

/* ----------------------------------------------------------------- footer */
// Ring captions: scale the type (never the tracking, Arabic stays joined) so
// each phrase wraps its circle exactly once without a seam overlap.
function fitRings(root) {
  root.querySelectorAll('.cf-orb__ring, .cf-top__ring').forEach((svg) => {
    const text = svg.querySelector('text');
    const path = svg.querySelector('path');
    if (!text || !path?.getTotalLength) return;
    text.style.fontSize = '';
    const length = text.getComputedTextLength();
    const size = parseFloat(getComputedStyle(text).fontSize);
    if (length > 0 && size > 0) text.style.fontSize = `${(size * (path.getTotalLength() * 0.985) / length).toFixed(2)}px`;
  });
}

function initFooter({ reduced, finePointer }) {
  const footer = document.querySelector('.agency-footer');
  if (!footer) return;
  if (document.fonts?.ready) document.fonts.ready.then(() => fitRings(footer));
  else fitRings(footer);

  // Statement lights up word by word (never per letter: Arabic stays joined).
  const statement = footer.querySelector('[data-cf-words]');
  if (statement && !reduced && !statement.dataset.cfSplit) {
    statement.dataset.cfSplit = '1';
    const words = statement.textContent.trim().split(/\s+/);
    statement.textContent = '';
    words.forEach((word, index) => {
      const span = document.createElement('span');
      span.className = 'cf-word';
      span.textContent = word;
      statement.append(span);
      if (index < words.length - 1) statement.append(' ');
    });
    gsap.fromTo(statement.querySelectorAll('.cf-word'), { opacity: 0.16 }, {
      opacity: 1, ease: 'none', stagger: 0.12,
      scrollTrigger: { trigger: statement, start: 'top 90%', end: 'top 42%', scrub: 0.6 },
    });
  }

  // Giant wordmark: copper fill sweeps in as the reader reaches the end.
  const mark = footer.querySelector('[data-cf-wordmark]');
  if (mark) {
    if (reduced) mark.style.setProperty('--fill', '1');
    else {
      gsap.fromTo(mark, { '--fill': 0 }, {
        '--fill': 1, ease: 'none',
        scrollTrigger: { trigger: mark, start: 'top bottom', end: 'bottom bottom-=60', scrub: 0.8 },
      });
    }
    if (finePointer && !reduced) {
      mark.addEventListener('pointermove', (event) => {
        const rect = mark.getBoundingClientRect();
        mark.style.setProperty('--mx', `${(event.clientX - rect.left).toFixed(0)}px`);
        mark.style.setProperty('--my', `${(event.clientY - rect.top).toFixed(0)}px`);
      }, { passive: true });
      mark.addEventListener('pointerenter', () => mark.classList.add('is-lit'));
      mark.addEventListener('pointerleave', () => mark.classList.remove('is-lit'));
    }
    let taps = 0;
    let tapTimer = 0;
    mark.addEventListener('click', (event) => {
      taps += 1;
      clearTimeout(tapTimer);
      tapTimer = setTimeout(() => { taps = 0; }, 650);
      if (taps >= 3) { taps = 0; signal(event.clientX, event.clientY); }
    });
  }

  footer.querySelector('.cf-top')?.addEventListener('click', (event) => {
    event.preventDefault();
    if (window.cordLenis) window.cordLenis.scrollTo(0, { duration: reduced ? 0 : 1.8 });
    else window.scrollTo({ top: 0, behavior: reduced ? 'auto' : 'smooth' });
  });

  inView(footer, (visible) => footer.classList.toggle('is-inview', visible), '120px 0px');
}

/* ------------------------------------------------------------ press echo */
const PRESSABLE = 'button, [role="button"], [role="tab"], .magnetic-link, .cf-orb, .omap__btn, a[class*="btn"], a[class*="cta"], a[class*="button"]';
function initPressEcho({ reduced }) {
  if (reduced || !('animate' in Element.prototype)) return;
  document.addEventListener('pointerdown', (event) => {
    if (event.button !== 0 || !event.isPrimary || !(event.target instanceof Element)) return;
    const element = event.target.closest(PRESSABLE);
    if (!element || element.disabled || element.closest('.cthread, .omap__view')) return;
    const rect = element.getBoundingClientRect();
    const depth = rect.width > 260 || rect.height > 120 ? 0.985 : 0.95;
    const press = element.animate([{ scale: 1 }, { scale: depth }], { duration: 140, easing: 'cubic-bezier(.3,.7,.4,1)', fill: 'forwards' });
    const controller = new AbortController();
    const release = () => {
      controller.abort();
      press.cancel();
      element.animate([{ scale: depth }, { scale: 1 }], { duration: 460, easing: 'cubic-bezier(.34,1.56,.64,1)' });
    };
    window.addEventListener('pointerup', release, { signal: controller.signal });
    window.addEventListener('pointercancel', release, { signal: controller.signal });

    const echo = document.createElement('span');
    echo.className = 'ct-echo';
    echo.setAttribute('aria-hidden', 'true');
    echo.style.left = `${event.clientX}px`;
    echo.style.top = `${event.clientY}px`;
    document.body.appendChild(echo);
    echo.animate(
      [{ transform: 'translate(-50%, -50%) scale(.15)', opacity: 0.7 }, { transform: 'translate(-50%, -50%) scale(1)', opacity: 0 }],
      { duration: 620, easing: 'cubic-bezier(.2,.7,.2,1)' },
    ).onfinish = () => echo.remove();
  }, { passive: true });
}

/* ------------------------------------------------------------ easter egg */
function signal(x = window.innerWidth / 2, y = window.innerHeight / 2) {
  if (document.querySelector('.ct-signal')) return;
  const layer = document.createElement('div');
  layer.className = 'ct-signal';
  layer.setAttribute('aria-hidden', 'true');
  layer.style.setProperty('--x', `${x}px`);
  layer.style.setProperty('--y', `${y}px`);
  layer.innerHTML = '<i></i><i></i><i></i><span class="ct-signal__scan"></span>';
  document.body.appendChild(layer);
  document.documentElement.classList.add('is-signal');
  toast(t('signal'), 'Cord Digital', 'signal');
  setTimeout(() => {
    layer.remove();
    document.documentElement.classList.remove('is-signal');
  }, 2800);
}

function initEasterEgg() {
  const code = ['ArrowUp', 'ArrowUp', 'ArrowDown', 'ArrowDown', 'ArrowLeft', 'ArrowRight', 'ArrowLeft', 'ArrowRight', 'KeyB', 'KeyA'];
  let step = 0;
  document.addEventListener('keydown', (event) => {
    if (event.target instanceof Element && event.target.closest('input, textarea, select, [contenteditable="true"]')) return;
    if (event.code === code[step]) step += 1;
    else step = event.code === code[0] ? 1 : 0;
    if (step === code.length) { step = 0; signal(); }
  });
}

export function initTouches({ reduced, rtl, finePointer }) {
  lang = document.documentElement.lang === 'ar' || rtl ? 1 : 0;
  initScrollThread({ reduced, finePointer });
  initOfficeMap({ reduced, rtl });
  initClocks();
  initFooter({ reduced, finePointer });
  initCopy();
  initPressEcho({ reduced });
  initEasterEgg();
}
