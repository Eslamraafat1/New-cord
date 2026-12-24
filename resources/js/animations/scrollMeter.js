import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

// Floating scroll meter: a live percentage with a ring that fills as the page
// is read. It turns into a "back to top" control once the reader is moving.
export function initScrollMeter({ reduced, rtl }) {
  if (document.querySelector('.scroll-meter')) return;
  const meter = document.createElement('button');
  meter.type = 'button';
  meter.className = 'scroll-meter';
  meter.setAttribute('aria-label', rtl ? 'العودة إلى الأعلى' : 'Back to top');
  meter.innerHTML = `
    <svg class="scroll-meter__ring" viewBox="0 0 44 44" aria-hidden="true">
      <circle cx="22" cy="22" r="19" class="scroll-meter__track"></circle>
      <circle cx="22" cy="22" r="19" class="scroll-meter__fill" pathLength="100"></circle>
    </svg>
    <span class="scroll-meter__arrow" aria-hidden="true">↑</span>
    <span class="scroll-meter__value" aria-hidden="true"><b>00</b><small>%</small></span>
    <span class="scroll-meter__label" aria-hidden="true">${rtl ? 'تصفّح' : 'SCROLL'}</span>`;
  document.body.appendChild(meter);
  const value = meter.querySelector('b');
  const fill = meter.querySelector('.scroll-meter__fill');
  let last = -1;

  const update = (progress) => {
    const pct = Math.round(progress * 100);
    if (pct === last) return;
    last = pct;
    value.textContent = pct < 10 ? `0${pct}` : String(pct);
    fill.style.strokeDashoffset = String(100 - pct);
    meter.classList.toggle('is-visible', pct > 1);
    meter.classList.toggle('is-done', pct >= 99);
  };

  ScrollTrigger.create({
    trigger: document.documentElement,
    start: 'top top',
    end: 'bottom bottom',
    invalidateOnRefresh: true,
    onUpdate: (self) => update(self.progress),
  });
  update(0);

  meter.addEventListener('click', () => {
    if (window.cordLenis) window.cordLenis.scrollTo(0, { duration: reduced ? 0 : 1.6 });
    else window.scrollTo({ top: 0, behavior: reduced ? 'auto' : 'smooth' });
  });
}
