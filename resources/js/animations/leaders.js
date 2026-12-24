import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

// Leadership index: rows sweep in, hovering a name floats that leader's
// portrait beside the cursor (tilting with pointer velocity), and each row
// opens into a bio panel.
export function initLeaders({ reduced, rtl, finePointer }) {
  const stage = document.querySelector('[data-leaders]');
  if (!stage) return;
  const leaders = [...stage.querySelectorAll('.leader')];

  // Portraits are uploaded small (250px squares): never stretch one past its natural
  // resolution inside the 4:5 cover box (phones widened it to 320px and it went soft).
  stage.querySelectorAll('.leader__photo').forEach((photo) => {
    const cap = () => {
      if (!photo.naturalWidth) return;
      photo.style.maxWidth = `${Math.floor(Math.min(photo.naturalWidth, photo.naturalHeight / 1.25))}px`;
    };
    if (photo.complete) cap();
    else photo.addEventListener('load', cap, { once: true });
  });

  leaders.forEach((leader) => {
    const row = leader.querySelector('.leader__row');
    row.addEventListener('click', () => {
      const open = !leader.classList.contains('is-open');
      leaders.forEach((other) => {
        if (other !== leader && other.classList.contains('is-open')) {
          other.classList.remove('is-open');
          other.querySelector('.leader__row').setAttribute('aria-expanded', 'false');
        }
      });
      leader.classList.toggle('is-open', open);
      row.setAttribute('aria-expanded', String(open));
      if (open && !reduced) {
        gsap.fromTo(leader.querySelectorAll('.leader__photo, .leader__bio > *'),
          { autoAlpha: 0, y: 30 }, { autoAlpha: 1, y: 0, duration: 0.7, stagger: 0.07, ease: 'power3.out', delay: 0.15 });
      }
      setTimeout(() => ScrollTrigger.refresh(), 650);
    });
  });

  if (reduced) return;

  gsap.from(stage.querySelectorAll('.leader'), {
    autoAlpha: 0, x: rtl ? 80 : -80, duration: 1, stagger: 0.09, ease: 'expo.out',
    scrollTrigger: { trigger: stage, start: 'top 75%', once: true },
  });
  gsap.from(stage.querySelectorAll('.leader'), {
    '--line': 0, duration: 1.4, stagger: 0.09, ease: 'power3.inOut',
    scrollTrigger: { trigger: stage, start: 'top 75%', once: true },
  });

  if (!finePointer) return;
  const float = document.createElement('div');
  float.className = 'leaders-float';
  float.setAttribute('aria-hidden', 'true');
  float.innerHTML = '<img alt="">';
  document.body.appendChild(float);
  const img = float.querySelector('img');
  img.src = leaders[0]?.dataset.photo || '';
  gsap.set(float, { xPercent: -50, yPercent: -50, autoAlpha: 0, scale: 0.6 });
  const xTo = gsap.quickTo(float, 'x', { duration: 0.55, ease: 'power3' });
  const yTo = gsap.quickTo(float, 'y', { duration: 0.55, ease: 'power3' });
  const rTo = gsap.quickTo(float, 'rotation', { duration: 0.6, ease: 'power3' });
  let lastX = 0;

  stage.addEventListener('pointermove', (event) => {
    xTo(event.clientX + (rtl ? -170 : 170));
    yTo(event.clientY);
    rTo(gsap.utils.clamp(-14, 14, (event.clientX - lastX) * 0.6));
    lastX = event.clientX;
  }, { passive: true });

  leaders.forEach((leader) => {
    const row = leader.querySelector('.leader__row');
    row.addEventListener('pointerenter', () => {
      if (leader.classList.contains('is-open')) return;
      if (img.getAttribute('src') !== leader.dataset.photo) img.src = leader.dataset.photo;
      gsap.to(float, { autoAlpha: 1, scale: 1, duration: 0.45, ease: 'back.out(1.6)', overwrite: 'auto' });
    });
    row.addEventListener('pointerleave', () => gsap.to(float, { autoAlpha: 0, scale: 0.6, duration: 0.3, overwrite: 'auto' }));
    row.addEventListener('click', () => gsap.to(float, { autoAlpha: 0, scale: 0.6, duration: 0.25, overwrite: 'auto' }));
  });
}
