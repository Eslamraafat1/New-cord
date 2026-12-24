// Service detail page (/Services/{slug}): kinetic hero, aperture band, velocity
// ticker, scroll-lit overview, stacked capability cards, process cord and the
// "next service" peek. Loaded only when [data-svc] is on the page.
import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import { splitWords } from '../manifesto';
import { whenReady, pauseOffscreen, trackPointer, maskWords, pad } from './shared';

gsap.registerPlugin(ScrollTrigger);

function hero(root, { reduced, finePointer }) {
  const stage = root.querySelector('[data-svc-hero]');
  if (!stage) return;
  if (!reduced) maskWords(stage.querySelector('[data-svc-title]'));
  whenReady(() => stage.classList.add('is-in'));
  pauseOffscreen([stage]);
  if (reduced) return;

  if (finePointer) {
    trackPointer(stage, '--mx', '--my');
    const frame = stage.querySelector('.svc-band__frame');
    if (frame) trackPointer(frame, '--bx', '--by');
  }

  // The band opens like an aperture and its artwork settles as it scrolls up.
  const band = stage.querySelector('[data-svc-band]');
  const frame = band?.querySelector('.svc-band__frame');
  if (frame) {
    gsap.fromTo(frame, { '--svc-cx': '6%', '--svc-is': 1.16 }, {
      '--svc-cx': '0%', '--svc-is': 1, ease: 'none',
      scrollTrigger: { trigger: band, start: 'top 92%', end: 'center 40%', scrub: 0.6 },
    });
  }
  const ghost = stage.querySelector('.svc-hero__ghost');
  if (ghost) {
    gsap.fromTo(ghost, { yPercent: 0 }, {
      yPercent: 45, ease: 'none',
      scrollTrigger: { trigger: stage, start: 'top top', end: 'bottom top', scrub: true },
    });
  }
}

// The ticker loops in CSS; scrolling briefly speeds it up (no idle loop).
function ticker(root, { reduced }) {
  const band = root.querySelector('[data-svc-loop]');
  if (!band) return;
  pauseOffscreen([band]);
  if (reduced) return;
  const track = band.querySelector('.svc-ticker__track');
  const anim = track?.getAnimations?.()[0];
  if (!anim) return;
  const proxy = { rate: 1 };
  const apply = () => { anim.playbackRate = proxy.rate; };
  ScrollTrigger.create({
    trigger: band, start: 'top bottom', end: 'bottom top',
    onUpdate: (self) => {
      const boost = Math.min(Math.abs(self.getVelocity()) / 450, 5);
      if (boost < 0.4) return;
      gsap.to(proxy, {
        rate: 1 + boost, duration: 0.25, overwrite: true, onUpdate: apply,
        onComplete: () => gsap.to(proxy, { rate: 1, duration: 1.4, ease: 'power2.out', onUpdate: apply }),
      });
    },
  });
}

// Overview copy lights up word by word as it scrolls through the viewport.
function overview(root, { reduced }) {
  const text = root.querySelector('[data-svc-lit]');
  if (!text || reduced) return;
  const words = splitWords(text);
  if (words.length < 4) return;
  text.classList.add('is-armed');
  let lit = 0;
  ScrollTrigger.create({
    trigger: text, start: 'top 82%', end: 'bottom 52%',
    onUpdate: (self) => {
      const next = Math.round(self.progress * words.length);
      if (next === lit) return;
      const [from, to, on] = next > lit ? [lit, next, true] : [next, lit, false];
      for (let i = from; i < to; i += 1) words[i].classList.toggle('is-lit', on);
      lit = next;
    },
    onLeave: () => { words.forEach((w) => w.classList.add('is-lit')); lit = words.length; },
  });
}

function capabilities(root, { reduced }) {
  const caps = root.querySelector('[data-svc-caps]');
  if (!caps) return;
  const cards = [...caps.querySelectorAll('.svc-cap')];
  const counter = caps.querySelector('[data-svc-counter]');
  const links = [...caps.querySelectorAll('[data-svc-jump]')];
  if (!cards.length) return;

  // Stacking needs every card to fit below the header; otherwise stay in flow.
  const tops = cards.map((_, i) => 118 + i * 16);
  const fits = () => cards.every((card, i) => card.firstElementChild.offsetHeight < window.innerHeight - tops[i] - 24);
  caps.classList.toggle('is-flat', !fits());

  let active = -1;
  const setActive = (index) => {
    if (index === active) return;
    active = index;
    links.forEach((link, i) => link.classList.toggle('is-active', i === index));
    if (counter) {
      counter.textContent = pad(index + 1);
      if (!reduced) counter.animate([{ transform: 'translateY(28%)', opacity: 0 }, { transform: 'none', opacity: 1 }], { duration: 520, easing: 'cubic-bezier(.22,1,.36,1)' });
    }
  };
  const triggers = cards.map((card, i) => ScrollTrigger.create({
    trigger: card, start: 'top 62%', end: 'bottom 62%',
    onToggle: (self) => { if (self.isActive) setActive(i); },
  }));
  setActive(0);

  links.forEach((link, i) => link.addEventListener('click', (event) => {
    const st = triggers[i];
    if (!st) return;
    event.preventDefault();
    event.stopPropagation(); // keep Lenis' global anchor handler (offset -100) from re-targeting the scroll
    // Sticky cards report their stuck position, so scroll to the natural one.
    const y = Math.max(0, st.start + window.innerHeight * 0.62 - tops[i] - 2);
    if (window.cordLenis) window.cordLenis.scrollTo(y, { duration: reduced ? 0 : 1.1 });
    else window.scrollTo({ top: y, behavior: reduced ? 'auto' : 'smooth' });
    history.replaceState(null, '', `#${cards[i].id}`);
  }));

  if (reduced) return;
  const mm = gsap.matchMedia();
  mm.add('(min-width: 1000px) and (min-height: 700px)', () => {
    if (caps.classList.contains('is-flat')) return;
    cards.slice(0, -1).forEach((card, i) => {
      gsap.fromTo(card.firstElementChild, { scale: 1, '--dim': 0 }, {
        scale: 0.94, '--dim': 1, ease: 'none',
        scrollTrigger: { trigger: cards[i + 1], start: 'top 58%', end: `top ${tops[i + 1]}px`, scrub: true },
      });
    });
  });
}

// The process cord draws itself and lights each step as it passes.
function processCord(root, { reduced }) {
  const section = root.querySelector('[data-svc-process]');
  if (!section || reduced) return;
  const track = section.querySelector('.svc-process__track');
  const steps = [...section.querySelectorAll('.svc-step')];
  if (!track || !steps.length) return;
  section.classList.add('is-armed');
  let lit = -1;
  const wide = window.matchMedia('(min-width: 1000px)');
  ScrollTrigger.create({
    trigger: track,
    start: 'top 80%',
    end: () => (wide.matches ? 'top 30%' : 'bottom 62%'),
    invalidateOnRefresh: true,
    onUpdate: (self) => {
      const p = self.progress;
      track.style.setProperty('--p', p.toFixed(4));
      const count = Math.floor(p * steps.length + 0.5);
      if (count === lit) return;
      lit = count;
      steps.forEach((step, i) => step.classList.toggle('is-lit', i < count));
    },
  });
}

// "Next service": the artwork peeks out beside the pointer on hover.
function nextPeek(root, { reduced, finePointer }) {
  const section = root.querySelector('[data-svc-next]');
  const link = section?.querySelector('[data-svc-next-link]');
  const peek = section?.querySelector('[data-svc-peek]');
  if (!link || !peek || reduced || !finePointer) return;
  gsap.set(peek, { xPercent: -50, yPercent: -50, x: 0, y: 0 });
  const xTo = gsap.quickTo(peek, 'x', { duration: 0.55, ease: 'power3' });
  const yTo = gsap.quickTo(peek, 'y', { duration: 0.55, ease: 'power3' });
  link.addEventListener('pointerenter', (event) => {
    const rect = section.getBoundingClientRect();
    gsap.set(peek, { x: event.clientX - rect.left, y: event.clientY - rect.top });
    section.classList.add('is-peeking');
  });
  link.addEventListener('pointermove', (event) => {
    const rect = section.getBoundingClientRect();
    xTo(event.clientX - rect.left);
    yTo(event.clientY - rect.top - 90);
  }, { passive: true });
  link.addEventListener('pointerleave', () => section.classList.remove('is-peeking'));
}

export function initService(root, opts) {
  hero(root, opts);
  ticker(root, opts);
  overview(root, opts);
  capabilities(root, opts);
  processCord(root, opts);
  nextPeek(root, opts);
}
