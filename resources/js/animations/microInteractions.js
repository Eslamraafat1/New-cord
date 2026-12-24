import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

// Cards that get the pointer tilt. GSAP is the only transform writer on them, so the
// tilt (rotationX/rotationY/z) composes with the scroll scrubs and batch reveals
// that drive the same element (y/rotate/scale) instead of overwriting them.
const TILT_SELECTOR = '.service-tile,.story-card,.editorial-card';

/**
 * Client marquee seams, homepage contact-field focus nudge, story symbol pop,
 * card tilt and magnetic buttons.
 */
export function initMicroInteractions({ reduced, finePointer, rtl }) {
  // Client marquee: duplicate each row once for a seamless loop.
  document.querySelectorAll('.logo-marquee__track').forEach((logoTrack, row) => {
    if (!logoTrack.children.length || logoTrack.dataset.seamless) return;
    [...logoTrack.children].forEach((mark) => {
      const clone = mark.cloneNode(true);
      clone.setAttribute('aria-hidden', 'true');
      clone.querySelectorAll('img').forEach((image) => { image.alt = ''; });
      logoTrack.appendChild(clone);
    });
    logoTrack.dataset.seamless = 'true';
    // Alternate rows drift in opposite directions.
    logoTrack.style.animationDirection = (rtl !== (row % 2 === 1)) ? 'reverse' : 'normal';
  });

  if (reduced) return;

  // Homepage project form: the focused field leans toward the reader.
  document.querySelectorAll('#contact .contact-field').forEach((field) => {
    const target = field.querySelector('input,textarea');
    if (!target) return;
    target.addEventListener('focus', () => {
      gsap.to(field, { x: rtl ? 3 : -3, scale: 1.008, duration: 0.26, ease: 'power3.out', overwrite: 'auto' });
    });
    target.addEventListener('blur', () => {
      gsap.to(field, { x: 0, scale: 1, duration: 0.28, ease: 'power3.out', overwrite: 'auto', clearProps: 'transform' });
    });
  });

  // Story card symbols spin into place the first time they are seen.
  document.querySelectorAll('.story-card__symbol').forEach((symbol) => {
    gsap.fromTo(symbol, { scale: 0.65, rotate: -20 }, {
      scale: 1, rotate: 0, duration: 0.7, ease: 'back.out(2)', clearProps: 'transform',
      scrollTrigger: { trigger: symbol, start: 'top 85%', once: true },
    });
  });

  // Card tilt and button attraction stay on pointer devices only.
  if (!finePointer) return;
  document.querySelectorAll(TILT_SELECTOR).forEach((card) => {
    if (card.parentElement?.classList.contains('is-scroll-stack')) return;
    initTilt(card);
  });

  document.querySelectorAll('.magnetic-link,.agency-footer__contact,.section-heading__link').forEach((button) => {
    button.addEventListener('pointermove', (event) => {
      const rect = button.getBoundingClientRect();
      gsap.to(button, { x: (event.clientX - rect.left - rect.width / 2) * 0.1, y: (event.clientY - rect.top - rect.height / 2) * 0.1, duration: 0.25, overwrite: 'auto' });
    });
    button.addEventListener('pointerleave', () => gsap.to(button, { x: 0, y: 0, duration: 0.55, ease: 'elastic.out(1, 0.5)', overwrite: 'auto' }));
  });
}

// Pointer tilt: up to 5deg toward the cursor plus a small lift in depth.
function initTilt(card, max = 5) {
  let rotX;
  let rotY;
  let lift;
  card.classList.add('has-tilt');
  card.addEventListener('pointerenter', () => {
    // Re-applied on every entry: a finished reveal clears the transform cache.
    gsap.set(card, { transformPerspective: 1100 });
    if (!rotX) {
      rotX = gsap.quickTo(card, 'rotationX', { duration: 0.5, ease: 'power3' });
      rotY = gsap.quickTo(card, 'rotationY', { duration: 0.5, ease: 'power3' });
      lift = gsap.quickTo(card, 'z', { duration: 0.6, ease: 'power3' });
    }
    lift(18);
  });
  card.addEventListener('pointermove', (event) => {
    if (!rotX) return;
    const rect = card.getBoundingClientRect();
    const x = (event.clientX - rect.left) / rect.width - 0.5;
    const y = (event.clientY - rect.top) / rect.height - 0.5;
    rotX(-y * 2 * max);
    rotY(x * 2 * max);
  }, { passive: true });
  card.addEventListener('pointerleave', () => {
    if (!rotX) return;
    rotX(0);
    rotY(0);
    lift(0);
  });
}
