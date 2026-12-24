import gsap from 'gsap';

// Two signature interaction layers that the studio CSS already describes but
// never had a runtime driver: a magnetic cursor ring and a per-card specular
// spotlight. Both are pointer-device + motion-safe only.
const SPOTLIGHT_SELECTOR = [
  '.spotlight-card',
  '.journal-card',
  '.insight-card',
  '.project-card',
  '.client-tile',
  '.board-card',
  '.editorial-card',
  '.case-feature-card',
  '.offer-item-card',
].join(',');

const CURSOR_SELECTOR = [
  'a[href]',
  'button:not([disabled])',
  '[data-tilt-card]',
  '.project-gallery',
  '.magnetic-link',
  '.faq-item',
  'summary',
  'input',
  'textarea',
  'select',
].join(',');

export function initCreativeLayer({ reduced, finePointer }) {
  if (reduced || !finePointer) return;

  // 1. Specular pointer spotlight — feeds --pointer-x/--pointer-y consumed by
  //    the existing ::before glow on cards.
  const cards = [...document.querySelectorAll(SPOTLIGHT_SELECTOR)];
  cards.forEach((card) => {
    card.addEventListener('pointermove', (event) => {
      const rect = card.getBoundingClientRect();
      card.style.setProperty('--pointer-x', `${((event.clientX - rect.left) / rect.width) * 100}%`);
      card.style.setProperty('--pointer-y', `${((event.clientY - rect.top) / rect.height) * 100}%`);
    }, { passive: true });
  });

  // 2. Magnetic cursor ring + companion dot — GSAP owns transform, CSS the
  //    colour states; the native cursor stays for accessibility.
  const ring = document.createElement('div');
  ring.className = 'cord-cursor-ring';
  ring.setAttribute('aria-hidden', 'true');
  document.body.appendChild(ring);
  gsap.set(ring, { xPercent: -50, yPercent: -50, scale: 1 });
  const ringX = gsap.quickTo(ring, 'x', { duration: 0.35, ease: 'power3' });
  const ringY = gsap.quickTo(ring, 'y', { duration: 0.35, ease: 'power3' });

  const dot = document.createElement('div');
  dot.className = 'cord-cursor-dot';
  dot.setAttribute('aria-hidden', 'true');
  document.body.appendChild(dot);
  gsap.set(dot, { xPercent: -50, yPercent: -50 });
  const dotX = gsap.quickTo(dot, 'x', { duration: 0.08, ease: 'power2' });
  const dotY = gsap.quickTo(dot, 'y', { duration: 0.08, ease: 'power2' });

  let shown = false;
  const show = () => {
    if (shown) return;
    shown = true;
    ring.classList.add('is-visible');
    dot.classList.add('is-visible');
  };
  const hide = () => {
    shown = false;
    ring.classList.remove('is-visible', 'is-active');
    dot.classList.remove('is-visible');
    gsap.to(ring, { scale: 1, duration: 0.3, ease: 'power3.out', overwrite: 'auto' });
  };
  const activate = () => {
    ring.classList.add('is-active');
    gsap.to(ring, { scale: 1.55, duration: 0.32, ease: 'power3.out', overwrite: 'auto' });
    gsap.to(dot, { scale: 0.4, duration: 0.3, ease: 'power3.out', overwrite: 'auto' });
  };
  const deactivate = () => {
    ring.classList.remove('is-active');
    gsap.to(ring, { scale: 1, duration: 0.32, ease: 'power3.out', overwrite: 'auto' });
    gsap.to(dot, { scale: 1, duration: 0.3, ease: 'power3.out', overwrite: 'auto' });
  };

  window.addEventListener('pointermove', (event) => {
    if (event.pointerType && event.pointerType !== 'mouse') return;
    ringX(event.clientX);
    ringY(event.clientY);
    dotX(event.clientX);
    dotY(event.clientY);
    show();
  }, { passive: true });

  document.addEventListener('pointerover', (event) => {
    const target = event.target;
    if (target instanceof Element && target.closest(CURSOR_SELECTOR)) activate();
  });
  document.addEventListener('pointerout', (event) => {
    const target = event.target;
    if (!(target instanceof Element) || !target.closest(CURSOR_SELECTOR)) return;
    const next = event.relatedTarget;
    if (next instanceof Element && next.closest(CURSOR_SELECTOR)) return;
    deactivate();
  });

  window.addEventListener('pointerdown', () => gsap.to(ring, { scale: 1.25, duration: 0.14, overwrite: 'auto' }));
  window.addEventListener('pointerup', () => {
    if (ring.classList.contains('is-active')) activate();
    else gsap.to(ring, { scale: 1, duration: 0.22, overwrite: 'auto' });
  });

  document.addEventListener('mouseleave', hide);
  document.addEventListener('mouseenter', () => { if (shown) { ring.classList.add('is-visible'); dot.classList.add('is-visible'); } });

  // The cursor chrome is decorative; release it when the page is discarded
  // (a page kept in the back/forward cache comes back with it intact).
  window.addEventListener('pagehide', (event) => { if (!event.persisted) { ring.remove(); dot.remove(); } });
}
