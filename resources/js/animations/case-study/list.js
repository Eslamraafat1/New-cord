// Case Studies listing: ring hero, pinned horizontal reel (stacked deck on
// phones), filterable index with a cursor preview, and the clients marquee.
import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import { Flip } from 'gsap/Flip';
import { whenReady, onVisible, magnetize, pad2, clamp } from './shared.js';

gsap.registerPlugin(ScrollTrigger, Flip);

export function initCaseList(root, { reduced, rtl, finePointer }) {
  initHero(root, { reduced, finePointer });
  initReel(root, { reduced, rtl, finePointer });
  initIndex(root, { reduced, rtl, finePointer });

  const clients = root.querySelector('[data-csx-clients]');
  onVisible(clients, (on) => clients.classList.toggle('is-live', on && !reduced), '80px');

  // This chunk arrives after ScrollTrigger's own load refresh; the pin adds
  // spacing that every trigger below it must account for.
  ScrollTrigger.refresh();
}

/* ------------------------------------------------------------------ hero */
function initHero(root, { reduced, finePointer }) {
  const hero = root.querySelector('[data-csx-hero]');
  whenReady(() => root.classList.add('is-in'));
  if (!hero) return;
  onVisible(hero, (on) => hero.classList.toggle('is-off', !on));

  // "Start the reel" lands on the first scene of the pinned reel (desktop) or on the
  // reel heading (stacked deck), instead of the generic anchor offset.
  const cue = hero.querySelector('.csx-hero__cue');
  const reel = root.querySelector('[data-csx-reel]');
  cue?.addEventListener('click', (event) => {
    if (!reel) return;
    event.preventDefault();
    event.stopPropagation();
    const pinned = reel.classList.contains('is-pinned');
    const target = pinned ? reel.querySelector('[data-csx-pin]') : reel;
    const y = Math.max(0, target.getBoundingClientRect().top + window.scrollY - (pinned ? 0 : 20));
    if (window.cordLenis) window.cordLenis.scrollTo(y, reduced ? { immediate: true } : { duration: 1.4 });
    else window.scrollTo({ top: y, behavior: reduced ? 'auto' : 'smooth' });
    if (!reel.hasAttribute('tabindex')) reel.setAttribute('tabindex', '-1');
    reel.focus({ preventScroll: true });
  });
  if (reduced) return;

  const orbit = hero.querySelector('[data-csx-orbit]');
  const copy = hero.querySelector('.csx-hero__copy');
  const scrub = { trigger: hero, start: 'top top', end: 'bottom top', scrub: 0.6, invalidateOnRefresh: true };
  gsap.fromTo(orbit, { rotationX: 0, y: 0, scale: 1 }, {
    rotationX: 26, y: () => -window.innerHeight * 0.1, scale: 1.16, ease: 'none', scrollTrigger: scrub,
  });
  gsap.fromTo(copy, { yPercent: 0 }, { yPercent: -16, ease: 'none', scrollTrigger: { ...scrub } });

  if (finePointer) {
    const tilt = hero.querySelector('[data-csx-tilt]');
    const rx = gsap.quickTo(tilt, 'rotationX', { duration: 1.4, ease: 'power3.out' });
    const ry = gsap.quickTo(tilt, 'rotationY', { duration: 1.4, ease: 'power3.out' });
    hero.addEventListener('pointermove', (event) => {
      ry((event.clientX / window.innerWidth - 0.5) * 18);
      rx((event.clientY / window.innerHeight - 0.5) * -9);
    }, { passive: true });
    hero.addEventListener('pointerleave', () => {
      rx(0);
      ry(0);
    });
  }
}

/* ------------------------------------------------------------------ reel */
function initReel(root, { reduced, rtl, finePointer }) {
  const reel = root.querySelector('[data-csx-reel]');
  if (!reel) return;
  const scenes = [...reel.querySelectorAll('[data-csx-scene]')];
  onVisible(reel, (on) => root.classList.toggle('is-reel-live', on && !reduced), '120px');
  if (finePointer && !reduced) reel.querySelectorAll('[data-csx-magnet]').forEach((btn) => magnetize(btn, 0.28));
  if (reduced || scenes.length < 2) return;

  const mm = gsap.matchMedia();
  mm.add('(min-width: 1024px)', () => pinReel(reel, scenes));
  mm.add('(max-width: 1023.98px) and (min-height: 641px)', () => stackDeck(scenes));
}

// Desktop: the section pins and vertical scroll drives the track sideways.
// Each scene reacts to its distance from the centre (3D turn, parallax index,
// fading copy), computed from cached geometry on every tween update only.
function pinReel(reel, scenes) {
  const pin = reel.querySelector('[data-csx-pin]');
  const viewport = reel.querySelector('[data-csx-viewport]');
  const track = reel.querySelector('[data-csx-track]');
  const nowEl = reel.querySelector('[data-csx-now]');
  const bar = reel.querySelector('[data-csx-bar]');
  const rtl = getComputedStyle(track).direction === 'rtl';
  reel.classList.add('is-pinned');

  const parts = scenes.map((scene) => {
    const num = scene.querySelector('[data-csx-num]');
    const client = scene.querySelector('.csx-scene__client');
    const copy = scene.querySelector('[data-csx-copy]');
    const shot = scene.querySelector('.csx-scene__shot');
    return {
      els: [num, client, copy, shot],
      num: gsap.quickSetter(num, 'x', 'px'),
      client: gsap.quickSetter(client, 'x', 'px'),
      copy: gsap.quickSetter(copy, 'opacity'),
      turn: gsap.quickSetter(shot, 'rotationY', 'deg'),
      scale: gsap.quickSetter(shot, 'scale'),
    };
  });
  const setBar = gsap.quickSetter(bar, 'scaleX');

  let vw = 0;
  let base = 0;
  let centres = [];
  let current = -1;
  const distance = () => Math.max(0, track.scrollWidth - viewport.clientWidth);

  // Geometry is read once per refresh (never per frame).
  const measure = () => {
    vw = viewport.clientWidth;
    const x = gsap.getProperty(track, 'x') || 0;
    base = track.getBoundingClientRect().left - viewport.getBoundingClientRect().left - x;
    centres = scenes.map((scene) => scene.offsetLeft + scene.offsetWidth / 2);
  };

  const apply = () => {
    const x = gsap.getProperty(track, 'x') || 0;
    let active = 0;
    let best = Infinity;
    centres.forEach((centre, i) => {
      const p = (base + x + centre - vw / 2) / vw;
      const a = Math.min(1.4, Math.abs(p));
      const part = parts[i];
      part.num(p * -240);
      part.client(p * -80);
      part.copy(1 - clamp((a - 0.28) * 1.3, 0, 0.72));
      part.turn(clamp(p * -20, -24, 24));
      part.scale(1 - Math.min(1, a) * 0.07);
      if (a < best) {
        best = a;
        active = i;
      }
    });
    if (active !== current) {
      current = active;
      if (nowEl) nowEl.textContent = pad2(active + 1);
    }
  };

  const tween = gsap.to(track, {
    x: () => (rtl ? 1 : -1) * distance(),
    ease: 'none',
    onUpdate() {
      apply();
      setBar(this.progress());
    },
  });
  const st = ScrollTrigger.create({
    trigger: pin,
    start: 'top top',
    end: () => `+=${distance()}`,
    pin: true,
    // Refresh before every other trigger so they all see the pin spacing.
    refreshPriority: 10,
    scrub: 0.8,
    animation: tween,
    anticipatePin: 1,
    invalidateOnRefresh: true,
    onRefresh: () => {
      measure();
      apply();
    },
  });
  measure();
  apply();

  // Keyboard: the section clips (it is not a scroll container), so a focused link in an
  // off-screen scene is brought in by scrolling the page to where the reel centres it.
  const onFocus = (event) => {
    const i = scenes.indexOf(event.target.closest('[data-csx-scene]'));
    const total = distance();
    if (i < 0 || !total || !event.target.matches(':focus-visible')) return;
    if (reel.scrollLeft) reel.scrollLeft = 0;
    const x = vw / 2 - base - centres[i];
    const y = st.start + clamp(rtl ? x / total : -x / total, 0, 1) * (st.end - st.start);
    if (Math.abs(window.scrollY - y) < 2) return;
    if (window.cordLenis) window.cordLenis.scrollTo(y, { immediate: true });
    else window.scrollTo(0, y);
  };
  track.addEventListener('focusin', onFocus);

  return () => {
    track.removeEventListener('focusin', onFocus);
    reel.classList.remove('is-pinned');
    gsap.set(parts.flatMap((part) => part.els).concat(bar), { clearProps: 'transform,opacity' });
  };
}

// Phones / tablets: sticky cards; the card underneath sinks and dims as the
// next one slides over it.
function stackDeck(scenes) {
  // A card taller than the room under its sticky offset would stick with its foot (the
  // CTA and the ticker) below the fold or under the fixed widgets, and the next card would
  // cover it before it was ever seen. Each offset is clamped so a card sticks only once its
  // foot is clear of the bottom widgets. Heights are read first, then every top is written.
  const place = () => {
    const room = window.innerHeight - 86;
    const heights = scenes.map((scene) => scene.offsetHeight);
    scenes.forEach((scene, i) => {
      scene.style.top = `${Math.round(Math.min(84 + i * 8, room - heights[i]))}px`;
    });
  };
  place();
  ScrollTrigger.addEventListener('refreshInit', place);

  scenes.forEach((scene, i) => {
    const next = scenes[i + 1];
    if (!next) return;
    const dim = scene.querySelector('.csx-scene__dim');
    const nextTop = () => parseFloat(getComputedStyle(next).top) || 90;
    gsap.timeline({
      scrollTrigger: {
        trigger: next,
        start: 'top bottom',
        end: () => `top ${nextTop()}px`,
        scrub: true,
        invalidateOnRefresh: true,
      },
    })
      .fromTo(scene, { scale: 1 }, { scale: 0.92, ease: 'none' }, 0)
      .fromTo(dim, { opacity: 0 }, { opacity: 0.55, ease: 'none' }, 0);
  });
  return () => {
    ScrollTrigger.removeEventListener('refreshInit', place);
    gsap.set(scenes, { clearProps: 'transform,top' });
  };
}

/* ------------------------------------------------------------------ index */
function initIndex(root, { reduced, rtl, finePointer }) {
  const index = root.querySelector('[data-csx-index]');
  if (!index) return;
  const rows = [...index.querySelectorAll('[data-csx-row]')];
  const chips = [...index.querySelectorAll('[data-csx-filter]')];
  const status = index.querySelector('[data-csx-status]');

  const say = (shown) => {
    if (status) status.textContent = status.dataset.tpl.replace(':n', shown).replace(':t', rows.length);
  };
  chips.forEach((chip) => chip.addEventListener('click', () => {
    if (chip.classList.contains('is-on')) return;
    chips.forEach((other) => {
      const on = other === chip;
      other.classList.toggle('is-on', on);
      other.setAttribute('aria-pressed', on ? 'true' : 'false');
    });
    const key = chip.dataset.csxFilter;
    const state = reduced ? null : Flip.getState(rows);
    let shown = 0;
    rows.forEach((row) => {
      const match = key === '*' || row.dataset.keys.split(' ').includes(key);
      row.hidden = !match;
      if (match) shown += 1;
    });
    say(shown);
    if (!state) {
      ScrollTrigger.refresh();
      return;
    }
    Flip.from(state, {
      duration: 0.6,
      ease: 'power3.inOut',
      onEnter: (els) => gsap.fromTo(els, { opacity: 0, y: 26 }, { opacity: 1, y: 0, duration: 0.55, ease: 'power3.out', stagger: 0.04, clearProps: 'opacity,transform' }),
      onComplete: () => ScrollTrigger.refresh(),
    });
  }));

  // Cursor-following preview (desktop, fine pointer).
  const peek = index.querySelector('[data-csx-peek]');
  const list = index.querySelector('[data-csx-list]');
  if (!peek || !list || !finePointer || !window.matchMedia('(min-width: 1024px)').matches) return;
  const items = [...peek.querySelectorAll('.csx-peek__item')];
  const lag = reduced ? 0.01 : 0.55;
  const xTo = gsap.quickTo(peek, 'x', { duration: lag, ease: 'power3.out' });
  const yTo = gsap.quickTo(peek, 'y', { duration: lag, ease: 'power3.out' });
  const rTo = gsap.quickTo(peek, 'rotation', { duration: 0.9, ease: 'power3.out' });
  let size = { w: 0, h: 0 };
  let lastX = 0;
  const target = (event) => {
    const gap = 36;
    const x = rtl
      ? Math.max(16, event.clientX - size.w - gap)
      : Math.min(window.innerWidth - size.w - 16, event.clientX + gap);
    return { x, y: clamp(event.clientY - size.h / 2, 16, window.innerHeight - size.h - 16) };
  };
  list.addEventListener('pointerenter', (event) => {
    size = { w: peek.offsetWidth, h: peek.offsetHeight };
    const { x, y } = target(event);
    gsap.set(peek, { x, y, rotation: 0 });
    lastX = event.clientX;
    peek.classList.add('is-on');
  });
  list.addEventListener('pointermove', (event) => {
    const { x, y } = target(event);
    xTo(x);
    yTo(y);
    if (!reduced) rTo(clamp((event.clientX - lastX) * 0.5, -9, 9));
    lastX = event.clientX;
  }, { passive: true });
  list.addEventListener('pointerleave', () => {
    peek.classList.remove('is-on');
    rTo(0);
  });
  rows.forEach((row) => row.addEventListener('pointerenter', () => {
    items.forEach((item) => item.classList.toggle('is-on', item.dataset.i === row.dataset.i));
  }));
}
