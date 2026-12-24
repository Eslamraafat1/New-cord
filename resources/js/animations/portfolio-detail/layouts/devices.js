import { whenReady } from '../core';

// MOBILE APPS: three phones rise in, fan apart while scrolling and lean toward
// the pointer.
export function devices({ root, gsap, reduced, finePointer, isMobile }) {
  const trio = root.querySelector('[data-pd-trio]');
  if (!trio) return;
  const [start, center, end] = trio.querySelectorAll('[data-pd-device]');

  if (reduced) {
    trio.classList.add('is-in');
    return;
  }
  whenReady(() => trio.classList.add('is-in'));

  const spread = isMobile ? 6 : 12;
  const tl = gsap.timeline({ scrollTrigger: { trigger: trio, start: 'top 75%', end: 'bottom top', scrub: 0.7 } });
  tl.fromTo(start, { yPercent: 8, xPercent: 0, rotation: -9 }, { yPercent: 2, xPercent: -spread, rotation: -15, ease: 'none' }, 0)
    .fromTo(end, { yPercent: 8, xPercent: 0, rotation: 9 }, { yPercent: 2, xPercent: spread, rotation: 15, ease: 'none' }, 0)
    .fromTo(center, { yPercent: 0 }, { yPercent: isMobile ? -6 : -10, ease: 'none' }, 0);

  if (finePointer) {
    const hero = root.querySelector('[data-pd-hero]');
    gsap.set(trio, { transformPerspective: 1600 });
    const rx = gsap.quickTo(trio, 'rotationX', { duration: 0.8, ease: 'power3.out' });
    const ry = gsap.quickTo(trio, 'rotationY', { duration: 0.8, ease: 'power3.out' });
    hero.addEventListener('pointermove', (event) => {
      const box = hero.getBoundingClientRect();
      rx(((event.clientY - box.top) / box.height - 0.5) * -6);
      ry(((event.clientX - box.left) / box.width - 0.5) * 12);
    });
    hero.addEventListener('pointerleave', () => { rx(0); ry(0); });
  }
}
