import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import SplitType from 'split-type';
import { afterLoader } from './afterLoader';

gsap.registerPlugin(ScrollTrigger);

// Seconds each slide stays before the carousel moves on by itself.
const SLIDE_SECONDS = 7;

// Wrap each SplitType `.line` with an inner block so the line can clip
// (overflow: hidden) while the inner block carries the translateY reveal.
// Arabic-safe: only ever splits into lines/words, never chars.
function maskTitle(titleEl) {
  let split;
  try {
    split = new SplitType(titleEl, { types: 'lines, words', lineClass: 'hero-line' });
  } catch {
    return null;
  }
  if (!split.lines || !split.lines.length) return null;
  split.lines.forEach((line) => {
    const inner = document.createElement('span');
    inner.className = 'hero-line-inner';
    while (line.firstChild) inner.appendChild(line.firstChild);
    line.appendChild(inner);
  });
  return split;
}

export function initHero({ reduced, rtl }) {
  const hero = document.querySelector('.owl-home');
  if (!hero) return;
  const section = hero.closest('.home-showcase');

  let lastCopy;
  let activeSplit;
  let entrancesReady = false;
  const animateSlide = () => {
    const copy = hero.querySelector('.owl-item.active .hero-slide__copy');
    if (!copy || copy === lastCopy) return;
    lastCopy = copy;
    if (reduced) return;

    const kicker = copy.querySelector('.hero-kicker');
    const titleEl = copy.querySelector('.hero-slide__title');
    const rest = copy.querySelectorAll('.hero-slide__description, .hero-slide__button');
    const veil = copy.closest('.hero-slide')?.querySelector('.hero-slide__veil');

    if (activeSplit) { activeSplit.revert(); activeSplit = null; }

    const tl = gsap.timeline({ defaults: { ease: 'power4.out' } });

    if (veil) {
      tl.fromTo(veil, {
        clipPath: rtl ? 'inset(0 0 0 100%)' : 'inset(0 100% 0 0)',
      }, {
        clipPath: 'inset(0 0% 0 0%)', duration: 0.95, ease: 'power3.inOut',
      }, 0);
    }
    if (kicker) tl.fromTo(kicker, { y: 18, opacity: 0 }, { y: 0, opacity: 1, duration: 0.6 }, 0.15);

    const lineTargets = titleEl ? maskTitle(titleEl) : null;
    if (lineTargets) {
      activeSplit = lineTargets;
      const inners = lineTargets.lines.map((l) => l.querySelector('.hero-line-inner'));
      tl.fromTo(inners, { yPercent: 115, rotate: rtl ? -4 : 4 }, {
        yPercent: 0, rotate: 0, duration: 1.05, stagger: 0.09,
      }, 0.22);
    } else if (titleEl) {
      tl.fromTo(titleEl, { y: 32, opacity: 0.65 }, { y: 0, opacity: 1, duration: 0.85 }, 0.22);
    }

    tl.fromTo(rest, { y: 24, opacity: 0 }, {
      y: 0, opacity: 1, duration: 0.75, stagger: 0.08, clearProps: 'transform,opacity',
    }, 0.5);

    const deck = copy.closest('.hero-slide')?.querySelector('.hero-slide__deck');
    if (deck) tl.fromTo(deck, { x: rtl ? 32 : -32, scale: 0.94, rotateY: rtl ? -8 : 8 }, {
      x: 0, scale: 1, rotateY: 0, duration: 0.9, clearProps: 'transform', overwrite: 'auto',
    }, 0.1);
  };

  const carousel = initCarouselDock({ hero, section, reduced });

  new MutationObserver(() => {
    carousel?.sync();
    if (entrancesReady) animateSlide();
  }).observe(hero, { subtree: true, attributes: true, attributeFilter: ['class'] });

  // The first entrance and the autoplay clock wait for the first-visit loader.
  afterLoader(() => {
    entrancesReady = true;
    animateSlide();
    carousel?.start();
  });

  // Idle float so the deck feels alive before anyone touches it.
  if (!reduced) {
    document.querySelectorAll('.hero-slide__deck').forEach((deck) => deck.classList.add('is-floating'));
  }

  if (reduced || !section) return;
  section.querySelectorAll('.hero-slide__image').forEach((image) => {
    gsap.to(image, {
      yPercent: -7, scale: 1.1, ease: 'none',
      scrollTrigger: { trigger: section, start: 'top top', end: 'bottom top', scrub: 1 },
    });
  });
}

// Wires the owl hero to its dock: progress segments that double as the autoplay
// clock, prev/next arrows, the "next slide" deck card and a pause toggle.
// Autoplay pauses while the hero is off screen, the tab is hidden, the pointer
// rests on a control, or keyboard focus enters the carousel (it then waits for
// the toggle, as the WAI-ARIA carousel pattern asks). Reduced motion: no autoplay.
function initCarouselDock({ hero, section, reduced }) {
  const $ = window.jQuery;
  const owl = $ && $(hero).data('owl.carousel');
  const dock = section?.querySelector('[data-hero-dock]');
  const controls = dock?.querySelector('[data-hero-controls]');
  if (!owl || !controls) return null;

  const segments = [...controls.querySelectorAll('[data-hero-go]')];
  const fills = segments.map((segment) => segment.querySelector('i'));
  const toggle = controls.querySelector('[data-hero-toggle]');
  const counter = dock.querySelector('[data-hero-count]');
  const count = segments.length;
  if (count < 2) return null;

  const items = () => [...hero.querySelectorAll('.owl-item')];
  const activeIndex = () => Math.max(0, items().findIndex((item) => item.classList.contains('active')));
  const goTo = (index) => $(hero).trigger('to.owl.carousel', [((index % count) + count) % count, 650]);

  let current = -1;
  let clock = null;
  let started = false;
  const paused = { user: reduced, hover: false, offscreen: false, hidden: document.hidden };
  const isPaused = () => Object.values(paused).some(Boolean);

  const applyPause = () => {
    dock.classList.toggle('is-paused', paused.user);
    if (toggle) {
      toggle.setAttribute('aria-label', paused.user ? toggle.dataset.labelPlay : toggle.dataset.labelPause);
      toggle.classList.toggle('is-paused', paused.user);
    }
    if (!clock) return;
    if (isPaused()) clock.pause();
    else clock.resume();
  };

  const runClock = (index) => {
    clock?.kill();
    clock = null;
    // Past segments read as full, the upcoming ones as empty.
    gsap.set(fills, { scaleX: (i) => (i < index ? 1 : 0) });
    if (reduced || !started) {
      gsap.set(fills[index], { scaleX: 1 });
      return;
    }
    clock = gsap.fromTo(fills[index], { scaleX: 0 }, {
      scaleX: 1, duration: SLIDE_SECONDS, ease: 'none', onComplete: () => goTo(index + 1),
    });
    if (isPaused()) clock.pause();
  };

  // Reflect the active slide: segment state, and only the visible slide stays
  // reachable by keyboard and assistive tech (owl keeps every slide in the DOM).
  const sync = () => {
    const index = activeIndex();
    if (index === current) return;
    current = index;
    items().forEach((item, i) => {
      const off = i !== index;
      if (item.inert !== off) item.inert = off;
      if (off) item.setAttribute('aria-hidden', 'true');
      else item.removeAttribute('aria-hidden');
    });
    segments.forEach((segment, i) => {
      segment.classList.toggle('is-active', i === index);
      if (i === index) segment.setAttribute('aria-current', 'true');
      else segment.removeAttribute('aria-current');
    });
    if (counter) counter.textContent = String(index + 1).padStart(2, '0');
    runClock(index);
  };

  segments.forEach((segment, i) => segment.addEventListener('click', () => goTo(i)));
  controls.querySelector('[data-hero-prev]')?.addEventListener('click', () => goTo(activeIndex() - 1));
  controls.querySelector('[data-hero-forward]')?.addEventListener('click', () => goTo(activeIndex() + 1));
  hero.addEventListener('click', (event) => {
    if (event.target.closest('[data-hero-next]')) goTo(activeIndex() + 1);
  });
  // The deck card is a button sitting on owl's drag surface: pressing it must
  // not start an owl drag. Nor may a press while a slide is still moving: owl
  // then freezes the stage and "snaps" to a computed slide, which can skip
  // several slides, so the transition is left to finish.
  hero.querySelectorAll('[data-hero-next]').forEach((card) => {
    card.addEventListener('mousedown', (event) => event.stopPropagation());
  });
  hero.addEventListener('mousedown', (event) => {
    if (owl.is('animating')) event.stopPropagation();
  }, true);

  if (reduced) {
    toggle?.remove();
  } else {
    toggle?.addEventListener('click', () => {
      paused.user = !paused.user;
      applyPause();
    });
    // Keyboard focus inside the carousel stops the rotation until the toggle restarts it.
    section.addEventListener('focusin', (event) => {
      if (event.target === toggle || !event.target.matches?.(':focus-visible')) return;
      if (!paused.user) { paused.user = true; applyPause(); }
    });
    section.querySelectorAll('.hero-dock__controls, .hero-slide__deck').forEach((zone) => {
      zone.addEventListener('pointerenter', (event) => { if (event.pointerType === 'mouse') { paused.hover = true; applyPause(); } });
      zone.addEventListener('pointerleave', () => { paused.hover = false; applyPause(); });
    });
    document.addEventListener('visibilitychange', () => { paused.hidden = document.hidden; applyPause(); });
    if ('IntersectionObserver' in window) {
      new IntersectionObserver(([entry]) => {
        paused.offscreen = entry.intersectionRatio < 0.35;
        applyPause();
      }, { threshold: [0, 0.35, 0.6] }).observe(section);
    }
  }

  section.classList.add('has-dock');
  controls.hidden = false;
  sync();
  applyPause();

  return {
    sync,
    start() {
      if (started) return;
      started = true;
      runClock(activeIndex());
    },
  };
}
