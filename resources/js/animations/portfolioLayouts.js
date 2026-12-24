import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

// Where every entrance lands unless a recipe says otherwise.
const ARRIVE = {
  x: 0, y: 0, rotation: 0, rotationX: 0, scale: 1, scaleX: 1, opacity: 1,
  clipPath: 'inset(0% 0% 0% 0%)',
};

// Entrance per layout: each discipline arrives in its own way.
const ENTER = {
  feed: (rtl) => ({ from: { y: 120, rotation: (rtl ? -1 : 1) * 6, opacity: 0 }, ease: 'back.out(1.3)' }),
  // The scrubbed stack below owns the billboard's scale: this entrance only moves y and
  // never clears the transform, or it would wipe that scale mid-scroll.
  billboard: () => ({ from: { y: 80, opacity: 0 }, to: { y: 0, opacity: 1 }, clear: 'opacity', ease: 'expo.out' }),
  index: (rtl) => ({ from: { x: rtl ? 80 : -80, opacity: 0 }, ease: 'expo.out' }),
  browser: () => ({ from: { y: 90, rotationX: 18, transformPerspective: 1200, opacity: 0 }, ease: 'expo.out' }),
  devices: () => ({ from: { y: 160, scale: 0.85, opacity: 0 }, ease: 'back.out(1.4)' }),
  wall: () => ({ from: { y: 60, opacity: 0, clipPath: 'inset(30% 0% 30% 0%)' }, ease: 'expo.out' }),
  cinema: () => ({ from: { scaleX: 0.7, opacity: 0 }, ease: 'expo.out' }),
  vinyl: (rtl) => ({ from: { y: 80, rotation: (rtl ? 1 : -1) * 8, opacity: 0 }, ease: 'back.out(1.5)' }),
  split: () => ({ from: { y: 70, opacity: 0 }, ease: 'expo.out' }),
};

export function initPortfolioLayouts({ reduced, rtl, finePointer }) {
  const stage = document.querySelector('[data-pf-layout]');
  if (!stage) return;
  const layout = stage.dataset.pfLayout;
  const cards = [...stage.querySelectorAll('[data-pf-card]')];
  if (!cards.length) return;

  // Keep the active tab in view on narrow screens.
  const current = document.querySelector('.pf-tab.is-current');
  if (current) {
    const tabs = current.closest('.pf-tabs');
    tabs.scrollLeft = current.offsetLeft - (tabs.clientWidth - current.offsetWidth) / 2;
  }

  if (reduced) return;

  const recipe = (ENTER[layout] || ENTER.split)(rtl);
  ScrollTrigger.batch(cards, {
    start: 'top 92%',
    once: true,
    onEnter: (batch) => gsap.fromTo(batch, recipe.from, {
      ...(recipe.to || ARRIVE),
      duration: 1.1,
      ease: recipe.ease,
      stagger: 0.09,
      clearProps: recipe.clear || 'transform,opacity,clipPath',
    }),
  });

  // INDEX: a floating preview of the project follows the cursor.
  if (layout === 'index' && finePointer) {
    const preview = document.createElement('div');
    preview.className = 'pf-preview';
    preview.setAttribute('aria-hidden', 'true');
    preview.innerHTML = '<img alt="">';
    document.body.appendChild(preview);
    const img = preview.querySelector('img');
    const px = gsap.quickTo(preview, 'x', { duration: 0.5, ease: 'power3.out' });
    const py = gsap.quickTo(preview, 'y', { duration: 0.5, ease: 'power3.out' });
    const rot = gsap.quickTo(preview, 'rotation', { duration: 0.6, ease: 'power3.out' });
    let lastX = 0;
    cards.forEach((card) => {
      card.addEventListener('pointerenter', () => {
        img.src = card.dataset.image;
        gsap.to(preview, { opacity: 1, scale: 1, duration: 0.4, ease: 'back.out(1.6)', overwrite: 'auto' });
      });
      card.addEventListener('pointerleave', () => gsap.to(preview, { opacity: 0, scale: 0.6, duration: 0.3, overwrite: 'auto' }));
    });
    window.addEventListener('pointermove', (e) => {
      px(e.clientX + (rtl ? -330 : 30));
      py(e.clientY - 110);
      rot(Math.max(-12, Math.min(12, (e.clientX - lastX) * 0.6)));
      lastX = e.clientX;
    });
  }

  // DEVICES: phones lean toward the pointer.
  if (layout === 'devices' && finePointer) {
    cards.forEach((card) => {
      const frame = card.querySelector('.pf-card__frame');
      const rx = gsap.quickTo(frame, 'rotationX', { duration: 0.6, ease: 'power3.out' });
      const ry = gsap.quickTo(frame, 'rotationY', { duration: 0.6, ease: 'power3.out' });
      card.addEventListener('pointermove', (e) => {
        const r = card.getBoundingClientRect();
        rx(((e.clientY - r.top) / r.height - 0.5) * -16);
        ry(((e.clientX - r.left) / r.width - 0.5) * 20);
      });
      card.addEventListener('pointerleave', () => { rx(0); ry(0); });
    });
  }

  // BILLBOARD: each sticky board shrinks back as the next one slides over it.
  if (layout === 'billboard') {
    cards.forEach((card, i) => {
      const next = cards[i + 1];
      if (!next) return;
      gsap.fromTo(card, { scale: 1, filter: 'brightness(1)' }, {
        scale: 0.95,
        filter: 'brightness(.82)',
        ease: 'none',
        scrollTrigger: { trigger: next, start: 'top 80%', end: 'top 20%', scrub: true },
      });
    });
  }

  // CINEMA: the frame image drifts slightly as it crosses the screen.
  if (layout === 'cinema') {
    cards.forEach((card) => {
      const image = card.querySelector('.pf-card__media img');
      gsap.fromTo(image, { yPercent: -6, scale: 1.12 }, {
        yPercent: 6, ease: 'none',
        scrollTrigger: { trigger: card, start: 'top bottom', end: 'bottom top', scrub: true },
      });
    });
  }
}
