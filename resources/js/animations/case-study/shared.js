// Small helpers shared by the case-study listing and detail chunks.
import gsap from 'gsap';

/** Run `fn` once the first-visit preloader has lifted (or on the next frame). */
export function whenReady(fn) {
  const loader = document.getElementById('cordLoader');
  if (!loader || loader.classList.contains('is-done')) {
    requestAnimationFrame(() => fn());
    return;
  }
  let fired = false;
  const go = () => {
    if (fired) return;
    fired = true;
    fn();
  };
  window.addEventListener('cord:loaded', go, { once: true });
  setTimeout(go, 4200);
}

/** Calls `cb(true|false)` as `el` enters / leaves the viewport. */
export function onVisible(el, cb, rootMargin = '0px') {
  if (!el) return null;
  if (!('IntersectionObserver' in window)) {
    cb(true);
    return null;
  }
  const io = new IntersectionObserver(([entry]) => cb(entry.isIntersecting), { rootMargin });
  io.observe(el);
  return io;
}

/** Magnetic pull toward the pointer; springs back on leave. */
export function magnetize(el, strength = 0.3) {
  const xTo = gsap.quickTo(el, 'x', { duration: 0.6, ease: 'power3.out' });
  const yTo = gsap.quickTo(el, 'y', { duration: 0.6, ease: 'power3.out' });
  el.addEventListener('pointermove', (event) => {
    const box = el.getBoundingClientRect();
    xTo((event.clientX - box.left - box.width / 2) * strength);
    yTo((event.clientY - box.top - box.height / 2) * strength);
  }, { passive: true });
  el.addEventListener('pointerleave', () => {
    xTo(0);
    yTo(0);
  });
}

export const pad2 = (n) => String(n).padStart(2, '0');
export const clamp = (v, min, max) => Math.min(max, Math.max(min, v));
