import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import { splitWords } from './manifesto';

gsap.registerPlugin(ScrollTrigger);

// About page, "one cord, one story": a live cord woven through the hero
// title, pillars braided into one cord as they are read, market shifts that
// strike out the old practice, stacked vision / mission cards, a portrait
// reel, an index-style FAQ and a 3D company-profile booklet tied with the cord.
// Hidden start states are set with transforms, CSS variables or classes only,
// so the global 2.4s opacity safety net can never strand content.

const pad = (n) => String(n).padStart(2, '0');
const ARABIC = /[\u0600-\u06FF]/;

/** Run `fn` once the first-visit loader has lifted (or right away). */
function whenLoaded(fn) {
  const loader = document.getElementById('cordLoader');
  if (!loader || loader.classList.contains('is-done')) { requestAnimationFrame(() => fn()); return; }
  let fired = false;
  const go = () => { if (!fired) { fired = true; fn(); } };
  window.addEventListener('cord:loaded', go, { once: true });
  setTimeout(go, 4200);
}

/** Odometer roll: the new value slides in from below (or above when it drops). */
function rollTo(el, value, reduced) {
  if (!el || el.textContent === value) return;
  const up = Number(value) >= Number(el.textContent);
  el.textContent = value;
  if (reduced) return;
  gsap.fromTo(el, { yPercent: up ? 100 : -100 }, { yPercent: 0, duration: 0.5, ease: 'power3.out', overwrite: true });
}

/** Wrap each character (Latin) or word (Arabic, never split) in a mask. Returns the inner spans. */
function splitMasked(el, byWord) {
  const text = el.textContent.replace(/\s+/g, ' ').trim();
  const holder = document.createElement('span');
  holder.setAttribute('aria-hidden', 'true');
  const inners = [];
  const mask = (part, cls) => {
    const outer = document.createElement('span');
    outer.className = cls;
    const inner = document.createElement('span');
    inner.textContent = part;
    outer.appendChild(inner);
    inners.push(inner);
    return outer;
  };
  text.split(' ').forEach((word, i, words) => {
    if (byWord) holder.appendChild(mask(word, 'abx-ch abx-ch--word'));
    else {
      // Characters of one word stay on one line.
      const group = document.createElement('span');
      group.className = 'abx-word';
      [...word].forEach((ch) => group.appendChild(mask(ch, 'abx-ch')));
      holder.appendChild(group);
    }
    if (i < words.length - 1) holder.appendChild(document.createTextNode(' '));
  });
  el.setAttribute('aria-label', text);
  el.textContent = '';
  el.appendChild(holder);
  return inners;
}

/* ------------------------------------------------------------------ hero */
function hero({ reduced, rtl, finePointer, isMobile }) {
  const root = document.querySelector('[data-abx-hero]');
  if (!root) return;
  const title = root.querySelector('[data-abx-title]');
  const portal = root.querySelector('.abx-portal');

  // Outlined echo behind the title, then the kinetic split.
  let pieces = [];
  let echo = null;
  if (title) {
    const text = title.textContent.replace(/\s+/g, ' ').trim();
    const byWord = rtl || ARABIC.test(text);
    if (!reduced) {
      pieces = splitMasked(title, byWord);
      gsap.set(pieces, { yPercent: 118, rotate: rtl ? -8 : 8 });
    }
    echo = document.createElement('span');
    echo.className = 'abx-hero__echo';
    echo.setAttribute('aria-hidden', 'true');
    // Painted by ::before from the attribute, so the h1's text stays the title once.
    echo.dataset.text = text;
    title.appendChild(echo);
  }

  let cord = null;
  import('./aboutCord').then(({ initCord }) => {
    cord = initCord(root, { rtl, isMobile, reduced });
    if (root.classList.contains('is-in')) cord?.start();
  }).catch(() => {});

  if (reduced) { root.classList.add('is-in'); return; }
  root.classList.add('is-armed');

  whenLoaded(() => {
    root.classList.add('is-in');
    cord?.start();
    gsap.fromTo(pieces, { yPercent: 118, rotate: rtl ? -8 : 8 }, {
      yPercent: 0, rotate: 0, duration: 1.25, ease: 'expo.out', stagger: { each: pieces.length > 4 ? 0.05 : 0.12 }, delay: 0.1,
    });
    if (echo) gsap.fromTo(echo, { xPercent: rtl ? 4 : -4 }, { xPercent: 0, duration: 2.2, ease: 'expo.out', delay: 0.3 });
  });

  // Pointer: the image lens tilts, the echo drifts against the pointer.
  if (finePointer && portal) {
    const rx = gsap.quickTo(portal, 'rotationX', { duration: 0.8, ease: 'power3' });
    const ry = gsap.quickTo(portal, 'rotationY', { duration: 0.8, ease: 'power3' });
    const ex = echo ? gsap.quickTo(echo, 'x', { duration: 1.2, ease: 'power3' }) : null;
    const ey = echo ? gsap.quickTo(echo, 'y', { duration: 1.2, ease: 'power3' }) : null;
    root.addEventListener('pointermove', (event) => {
      const nx = event.clientX / window.innerWidth - 0.5;
      const ny = event.clientY / window.innerHeight - 0.5;
      rx(-ny * 10);
      ry(nx * 14);
      if (ex) { ex(-nx * 26); ey(-ny * 16); }
    }, { passive: true });
    root.addEventListener('pointerleave', () => { rx(0); ry(0); if (ex) { ex(0); ey(0); } });
  }

  // Scroll exit: letters drift apart, the lens sinks back.
  const masks = title ? [...title.querySelectorAll('.abx-ch')] : [];
  const mid = (masks.length - 1) / 2;
  const exit = gsap.timeline({ scrollTrigger: { trigger: root, start: 'top top', end: 'bottom top', scrub: 0.6 } });
  masks.forEach((mask, i) => {
    exit.fromTo(mask, { y: 0, x: 0 }, { y: (i % 2 ? -1 : 1) * (isMobile ? 18 : 46), x: (i - mid) * (isMobile ? 4 : 10), ease: 'none' }, 0);
  });
  if (portal) exit.fromTo(root.querySelector('.abx-hero__visual'), { y: 0, scale: 1 }, { y: isMobile ? 30 : 90, scale: 0.9, ease: 'none' }, 0);
}

/* --------------------------------------------------------------- pillars */
function buildBraid(braid) {
  const svg = braid?.querySelector('.abx-braid__svg');
  if (!svg) return { lit: [], head: null };
  const ns = 'http://www.w3.org/2000/svg';
  const lit = [];
  const draw = () => {
    const w = Math.max(200, braid.clientWidth);
    const h = Math.max(20, braid.clientHeight);
    const lambda = w < 600 ? 70 : 120;
    const amp = h * 0.32;
    svg.setAttribute('viewBox', `0 0 ${w} ${h}`);
    const paths = [];
    for (let k = 0; k < 3; k++) {
      let d = '';
      for (let x = 0; x <= w; x += 4) {
        const y = h / 2 + amp * Math.sin((x / lambda) * Math.PI * 2 + (k * Math.PI * 2) / 3);
        d += `${x ? 'L' : 'M'}${x.toFixed(1)} ${y.toFixed(2)}`;
      }
      paths.push(d);
    }
    if (!svg.childNodes.length) {
      ['abx-braid__base', 'abx-braid__lit'].forEach((cls) => paths.forEach((d, k) => {
        const p = document.createElementNS(ns, 'path');
        p.setAttribute('class', cls);
        p.setAttribute('pathLength', '1');
        p.dataset.k = k;
        svg.appendChild(p);
        if (cls === 'abx-braid__lit') lit.push(p);
      }));
    }
    svg.querySelectorAll('path').forEach((p) => p.setAttribute('d', paths[+p.dataset.k]));
  };
  draw();
  const head = document.createElement('span');
  head.className = 'abx-braid__head';
  braid.appendChild(head);
  if ('ResizeObserver' in window) {
    let w = braid.clientWidth;
    new ResizeObserver(() => { if (braid.clientWidth !== w) { w = braid.clientWidth; draw(); } }).observe(braid);
  }
  return { lit, head };
}

function pillars({ reduced, isMobile }) {
  const section = document.querySelector('[data-abx-pillars]');
  if (!section) return;
  const stage = section.querySelector('.abx-pillars__stage');
  const panels = [...section.querySelectorAll('[data-abx-pillar]')];
  const count = section.querySelector('[data-abx-pillar-count]');
  const braid = section.querySelector('[data-abx-braid]');
  const ticks = braid ? [...braid.querySelectorAll('.abx-braid__ticks i')] : [];
  const glow = section.querySelector('.abx-pillars__glow');
  const n = panels.length;
  const { lit } = buildBraid(braid);
  if (!n) return;
  if (reduced) {
    section.classList.add('is-static');
    braid?.style.setProperty('--p', 1);
    braid?.classList.add('is-done');
    ticks.forEach((t) => t.classList.add('is-on'));
    return;
  }

  section.classList.add('is-pinned');
  // Panel 01 has no entrance tween, only an exit fromTo (immediateRender:false).
  // GSAP records the pre-tween value of --abx-v when that exit first inits and
  // restores it whenever ScrollTrigger rewinds the timeline (every refresh).
  // The first panel has no --abx-v of its own, so the recorded value was "" -> 0
  // and pillar 01 stayed invisible under "01 / 03". Give it an explicit visible
  // state before the timeline exists so every rewind lands on it.
  gsap.set(panels[0], { '--abx-v': 1, y: 0, filter: 'blur(0px)' });
  const words = panels.map((panel) => splitWords(panel.querySelector('.abx-pillar__text')));
  words.forEach((list) => gsap.set(list, { opacity: 0.14 }));
  const D = 3;
  const spots = [['72%', '38%'], ['26%', '62%'], ['64%', '74%'], ['40%', '30%']];
  let current = -1;
  const setActive = (idx) => {
    if (idx === current) return;
    current = idx;
    panels.forEach((panel, i) => panel.classList.toggle('is-current', i === idx));
    rollTo(count, pad(idx + 1));
    ticks.forEach((t, i) => t.classList.toggle('is-on', i <= idx));
    lit.forEach((p, k) => p.classList.toggle('is-active', k === idx % 3));
  };
  setActive(0);

  const tl = gsap.timeline({
    defaults: { ease: 'none' },
    scrollTrigger: {
      trigger: section,
      start: 'top top',
      end: () => '+=' + Math.round(window.innerHeight * (isMobile ? 1.15 : 1.5) * n),
      pin: stage,
      scrub: 0.6,
      anticipatePin: 1,
      refreshPriority: 5,
      invalidateOnRefresh: true,
      onUpdate: (self) => {
        setActive(Math.min(n - 1, Math.floor(self.progress * n * 0.9999)));
        braid?.classList.toggle('is-done', self.progress > 0.985);
      },
    },
  });

  if (braid) tl.fromTo(braid, { "--p": 0 }, { "--p": 1, duration: n * D }, 0);
  // Panel visibility runs through the --abx-v variable, never inline opacity:
  // the global 2.4s safety net clears inline opacity:0, which would stack an
  // exited panel over the live one after a reload or a deep link mid-pin.
  panels.forEach((panel, i) => {
    const t0 = i * D;
    const list = words[i];
    const num = panel.querySelector('.abx-pillar__num');
    const text = panel.querySelector('.abx-pillar__text');
    if (i > 0) {
      tl.fromTo(panel, { '--abx-v': 0, y: 70 }, { '--abx-v': 1, y: 0, duration: 0.55, ease: 'power3.out' }, t0);
      tl.fromTo(text,
        { clipPath: 'inset(100% -10% -20% -10%)' },
        { clipPath: 'inset(-10% -10% -20% -10%)', duration: 0.6, ease: 'power3.out' }, t0);
    }
    tl.fromTo(num, { yPercent: 18, rotate: -4 }, { yPercent: -18, rotate: 4, duration: D }, t0);
    const step = Math.max(0.02, 1.9 / Math.max(list.length, 1));
    list.forEach((word, w) => tl.to(word, { opacity: 1, duration: 0.28 }, t0 + 0.45 + w * step));
    const [gx, gy] = spots[i % spots.length];
    if (glow) tl.to(glow, { '--gx': gx, '--gy': gy, duration: 0.8, ease: 'power2.inOut' }, t0);
    if (i < n - 1) {
      tl.fromTo(panel,
        { '--abx-v': 1, y: 0, filter: 'blur(0px)' },
        { '--abx-v': 0, y: -60, filter: 'blur(10px)', duration: 0.45, ease: 'power2.in', immediateRender: false }, t0 + D - 0.45);
    }
  });
}

/* ----------------------------------------------------------------- shift */
function shift({ reduced }) {
  const section = document.querySelector('[data-abx-shift]');
  if (!section) return;
  const rows = [...section.querySelectorAll('[data-abx-shift-row]')];
  const count = section.querySelector('[data-abx-shift-count]');
  const bar = section.querySelector('[data-abx-shift-bar]');
  if (reduced || !rows.length) return; // CSS default is the transformed state

  section.classList.add('is-armed');
  const done = rows.map(() => false);
  const update = () => {
    const total = done.filter(Boolean).length;
    rollTo(count, pad(total), reduced);
    bar?.style.setProperty('--p', (total / rows.length).toFixed(3));
  };
  rows.forEach((row, i) => {
    // Explicit start and end values: a from() would re-read them on refresh.
    gsap.fromTo(row, { '--p': 0 }, {
      '--p': 1,
      ease: 'none',
      scrollTrigger: {
        trigger: row,
        start: 'top 80%',
        end: 'top 44%',
        scrub: 0.5,
        onUpdate: (self) => {
          const on = self.progress > 0.55;
          if (on === done[i]) return;
          done[i] = on;
          row.classList.toggle('is-on', on);
          update();
        },
      },
    });
  });
  update();
}

/* -------------------------------------------------------- vision/mission */
function visionMission({ reduced }) {
  const section = document.querySelector('[data-abx-vm]');
  if (!section) return;
  const panels = [...section.querySelectorAll('[data-abx-vm-panel]')];
  const allCards = panels.flatMap((panel) => [...panel.querySelectorAll('[data-abx-card]')]);

  // A card taller than the room under its sticky offset would hide its own end,
  // so such cards simply scroll. Reads are batched before the class writes.
  const fit = () => {
    allCards.forEach((card) => card.classList.remove('is-loose'));
    const room = window.innerHeight;
    const sizes = allCards.map((card) => [card, card.offsetHeight, parseFloat(getComputedStyle(card).top) || 0]);
    sizes.forEach(([card, h, top]) => card.classList.toggle('is-loose', h > room - top - 24));
  };
  fit();
  // Web fonts change card heights, so measure again once they are in.
  if (document.fonts?.ready) document.fonts.ready.then(fit).catch(() => {});
  let fitQueued = 0;
  window.addEventListener('resize', () => {
    cancelAnimationFrame(fitQueued);
    fitQueued = requestAnimationFrame(fit);
  }, { passive: true });

  panels.forEach((panel) => {
    const cards = [...panel.querySelectorAll('[data-abx-card]')];
    const count = panel.querySelector('[data-abx-vm-count]');
    const ghost = panel.querySelector('.abx-vm__ghost');
    // The index is information, not motion: it tracks the reader in every mode.
    cards.forEach((card, i) => {
      ScrollTrigger.create({
        trigger: card,
        start: 'top 62%',
        onEnter: () => rollTo(count, pad(i + 1), reduced),
        onLeaveBack: () => rollTo(count, pad(Math.max(1, i)), reduced),
      });
    });
    if (reduced) return;
    if (ghost) {
      gsap.fromTo(ghost, { xPercent: 0 }, {
        xPercent: document.documentElement.dir === 'rtl' ? 14 : -14, ease: 'none',
        scrollTrigger: { trigger: panel, start: 'top bottom', end: 'bottom top', scrub: 0.8 },
      });
    }
    cards.forEach((card, i) => {
      const face = card.querySelector('.abx-card__face');
      gsap.fromTo(face, { rotationX: -14, y: 50 }, {
        rotationX: 0, y: 0, ease: 'none',
        scrollTrigger: { trigger: card, start: 'top bottom', end: 'top 58%', scrub: 0.6 },
      });
      const next = cards[i + 1];
      if (!next) return;
      gsap.fromTo(card, { '--cover': 0 }, {
        '--cover': 1, ease: 'none',
        scrollTrigger: {
          trigger: next,
          start: 'top bottom',
          end: () => `top ${Math.round(parseFloat(getComputedStyle(next).top) || 0)}px`,
          scrub: true,
          invalidateOnRefresh: true,
        },
      });
    });
  });
}

/* ---------------------------------------------------------------- people */
function people({ reduced, finePointer }) {
  const section = document.querySelector('[data-abx-people]');
  if (!section) return;
  const items = [...section.querySelectorAll('[data-abx-person]')];
  const open = (item) => items.forEach((el) => el.classList.toggle('is-open', el === item));
  items.forEach((item, i) => {
    item.style.setProperty('--d', i);
    if (finePointer) item.addEventListener('pointerenter', () => open(item));
    item.addEventListener('click', () => open(item));
    // Keyboard users reach every portrait (and its role) by Tab.
    item.addEventListener('focus', () => open(item));
  });
  if (reduced || !('IntersectionObserver' in window)) return;
  section.classList.add('is-armed');
  const io = new IntersectionObserver(([entry]) => {
    if (!entry.isIntersecting) return;
    io.disconnect();
    section.classList.add('is-in');
  }, { rootMargin: '0px 0px -18% 0px' });
  io.observe(section.querySelector('[data-abx-reel]') || section);
}

/* ------------------------------------------------------------------- faq */
function faq({ reduced }) {
  const root = document.querySelector('[data-abx-faq]');
  if (!root) return;
  const items = [...root.querySelectorAll('[data-abx-q]')];
  const buttons = items.map((item) => item.querySelector('.abx-q__btn'));
  const now = root.querySelector('[data-abx-faq-now]');
  if (!items.length) return;
  root.classList.add('is-armed');
  // Collapse instantly (no transition) so ScrollTrigger measures the final height.
  requestAnimationFrame(() => requestAnimationFrame(() => root.classList.add('is-ready')));

  const set = (item, isOpen) => {
    item.classList.toggle('is-open', isOpen);
    item.querySelector('.abx-q__btn')?.setAttribute('aria-expanded', String(isOpen));
  };
  let refreshTimer = 0;
  const refreshLater = () => {
    clearTimeout(refreshTimer);
    refreshTimer = setTimeout(() => ScrollTrigger.refresh(), 700);
  };

  buttons.forEach((btn, i) => {
    if (!btn) return;
    btn.addEventListener('click', () => {
      const item = items[i];
      const willOpen = !item.classList.contains('is-open');
      // Keep the clicked question still while an open answer above it collapses.
      const above = items.slice(0, i).find((el) => el.classList.contains('is-open'));
      const shift = above ? above.querySelector('.abx-q__panel').offsetHeight : 0;
      items.forEach((other) => { if (other !== item) set(other, false); });
      set(item, willOpen);
      if (willOpen) rollTo(now, pad(i + 1), reduced);
      if (shift && !reduced) {
        const target = window.scrollY - shift;
        if (window.cordLenis) window.cordLenis.scrollTo(target, { duration: 0.6 });
        else window.scrollTo({ top: target, behavior: 'smooth' });
      }
      refreshLater();
    });
    btn.addEventListener('keydown', (event) => {
      let next = -1;
      if (event.key === 'ArrowDown') next = (i + 1) % buttons.length;
      else if (event.key === 'ArrowUp') next = (i - 1 + buttons.length) % buttons.length;
      else if (event.key === 'Home') next = 0;
      else if (event.key === 'End') next = buttons.length - 1;
      if (next < 0) return;
      event.preventDefault();
      buttons[next]?.focus();
    });
  });
}

/* ------------------------------------------------------------------- cta */
function cta({ reduced, rtl, finePointer }) {
  const root = document.querySelector('[data-abx-cta]');
  if (!root) return;
  const inner = root.querySelector('.abx-cta__inner');
  const book = root.querySelector('[data-abx-book]');
  const btn = root.querySelector('[data-abx-magnetic]');
  const title = root.querySelector('[data-abx-cta-title]');

  // Hovering or focusing the download unties the cord and opens the deck.
  if (btn) {
    const on = () => root.classList.add('is-open');
    const off = () => root.classList.remove('is-open');
    btn.addEventListener('pointerenter', on);
    btn.addEventListener('pointerleave', off);
    btn.addEventListener('focus', on);
    btn.addEventListener('blur', off);
  }
  if (reduced) return;

  gsap.fromTo(root, { '--abx-scroll': 0 }, {
    '--abx-scroll': 1, ease: 'none',
    scrollTrigger: { trigger: root, start: 'top 90%', end: 'center 55%', scrub: 0.8 },
  });

  if (title) {
    const words = splitMasked(title, true);
    gsap.fromTo(words, { yPercent: 115, rotate: rtl ? -5 : 5 }, {
      yPercent: 0, rotate: 0, duration: 1.1, ease: 'expo.out', stagger: 0.06,
      scrollTrigger: { trigger: title, start: 'top 85%', once: true },
    });
  }

  if (finePointer && book && inner) {
    const tx = gsap.quickTo(book, '--tx', { duration: 0.9, ease: 'power3' });
    const ty = gsap.quickTo(book, '--ty', { duration: 0.9, ease: 'power3' });
    inner.addEventListener('pointermove', (event) => {
      const r = inner.getBoundingClientRect();
      const nx = (event.clientX - r.left) / r.width - 0.5;
      const ny = (event.clientY - r.top) / r.height - 0.5;
      tx(-ny * 18);
      ty(nx * 26);
    }, { passive: true });
    inner.addEventListener('pointerleave', () => { tx(0); ty(0); });
  }

  if (finePointer && btn) {
    const label = btn.querySelector('.abx-cta__btn-label');
    const icon = btn.querySelector('i');
    const bx = gsap.quickTo(btn, 'x', { duration: 0.4, ease: 'power3' });
    const by = gsap.quickTo(btn, 'y', { duration: 0.4, ease: 'power3' });
    const lx = label ? gsap.quickTo(label, 'x', { duration: 0.45, ease: 'power3' }) : null;
    const ix = icon ? gsap.quickTo(icon, 'x', { duration: 0.35, ease: 'power3' }) : null;
    const iy = icon ? gsap.quickTo(icon, 'y', { duration: 0.35, ease: 'power3' }) : null;
    btn.addEventListener('pointermove', (event) => {
      const r = btn.getBoundingClientRect();
      const dx = event.clientX - (r.left + r.width / 2);
      const dy = event.clientY - (r.top + r.height / 2);
      bx(dx * 0.22); by(dy * 0.32);
      if (lx) lx(dx * 0.06);
      if (ix) { ix(dx * 0.12); iy(dy * 0.18); }
    }, { passive: true });
    btn.addEventListener('pointerleave', () => {
      gsap.to(btn, { x: 0, y: 0, duration: 0.8, ease: 'elastic.out(1, 0.45)', overwrite: true });
      if (label) gsap.to(label, { x: 0, duration: 0.6, ease: 'power3.out', overwrite: true });
      if (icon) gsap.to(icon, { x: 0, y: 0, duration: 0.6, ease: 'power3.out', overwrite: true });
    });
  }
}

export function initAboutPage({ reduced, rtl, isMobile, finePointer = false }) {
  if (!document.querySelector('[data-abx-hero]')) return;
  hero({ reduced, rtl, finePointer, isMobile });
  pillars({ reduced, isMobile });
  shift({ reduced });
  visionMission({ reduced });
  people({ reduced, finePointer });
  faq({ reduced });
  cta({ reduced, rtl, finePointer });
}
