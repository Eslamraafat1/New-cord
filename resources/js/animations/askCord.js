import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

const pad = (n) => String(n).padStart(2, '0');

// Homepage FAQ as a live conversation with Cord. Every Q&A is server-rendered
// (crawlable, readable without JS); with motion on, items wait as "pending"
// and are asked through the quick-reply chips, answered after a typing beat.
export function initAskCord({ reduced, rtl, finePointer }) {
  const section = document.querySelector('[data-askcord]');
  if (!section) return;
  const thread = section.querySelector('[data-ask-thread]');
  const chipsWrap = section.querySelector('[data-ask-chips]');
  const items = [...section.querySelectorAll('[data-ask-item]')];
  const chips = [...section.querySelectorAll('[data-ask-chip]')];
  const counter = section.querySelector('[data-ask-count]');
  const glyph = section.querySelector('[data-ask-glyph]');
  if (!items.length) return;

  if (reduced) {
    section.classList.add('is-static');
    if (counter) counter.textContent = pad(items.length);
    return;
  }

  section.classList.add('is-live');
  chipsWrap.hidden = false;
  items.forEach((item) => item.classList.add('is-pending'));

  // Scroll hint: the chip list fades at the bottom while more questions wait below.
  const updateMore = () => {
    const more = chipsWrap.scrollTop + chipsWrap.clientHeight < chipsWrap.scrollHeight - 4;
    if (more !== chipsWrap.classList.contains('is-more')) chipsWrap.classList.toggle('is-more', more);
  };
  chipsWrap.addEventListener('scroll', updateMore, { passive: true });
  if ('ResizeObserver' in window) new ResizeObserver(updateMore).observe(chipsWrap);
  else requestAnimationFrame(updateMore);

  let asked = 0;
  const queue = [];
  let busy = false;

  const scrollThread = () => thread.scrollTo({ top: thread.scrollHeight, behavior: 'smooth' });

  const run = (index) => {
    const item = items[index];
    const chip = chips[index];
    if (!item || !item.classList.contains('is-pending')) { busy = false; next(); return; }
    busy = true;
    chip?.classList.add('is-asked');
    chip?.setAttribute('aria-pressed', 'true');
    thread.appendChild(item);
    item.classList.remove('is-pending');
    item.classList.add('is-typing');
    asked += 1;
    if (counter) counter.textContent = pad(asked);
    const q = item.querySelector('.ask-bubble--q');
    const a = item.querySelector('.ask-bubble--a');
    const answerText = a.querySelector('p').textContent.length;
    gsap.timeline({ onComplete: () => { busy = false; next(); } })
      .from(q, { y: 26, scale: 0.86, opacity: 0, transformOrigin: rtl ? '0% 100%' : '100% 100%', duration: 0.5, ease: 'back.out(1.7)' })
      .add(scrollThread)
      .from(a, { y: 18, scale: 0.9, opacity: 0, transformOrigin: rtl ? '100% 100%' : '0% 100%', duration: 0.4, ease: 'back.out(1.6)' }, '+=0.25')
      .add(scrollThread)
      .add(() => {
        item.classList.remove('is-typing');
        gsap.from(a.querySelector('p'), { opacity: 0, y: 8, duration: 0.45, ease: 'power2.out' });
        scrollThread();
      }, `+=${Math.min(1.3, 0.55 + answerText / 500)}`)
      .to({}, { duration: 0.35 });
  };

  function next() {
    if (busy || !queue.length) return;
    run(queue.shift());
  }

  const ask = (index) => {
    if (queue.includes(index) || !items[index].classList.contains('is-pending')) {
      // Already answered: bring it back into view with a nudge.
      if (!items[index].classList.contains('is-pending')) {
        thread.scrollTo({ top: items[index].offsetTop - 12, behavior: 'smooth' });
        gsap.fromTo(items[index].querySelector('.ask-bubble--a'), { scale: 0.96 }, { scale: 1, duration: 0.6, ease: 'elastic.out(1, 0.5)' });
      }
      return;
    }
    queue.push(index);
    next();
  };

  chips.forEach((chip) => {
    chip.setAttribute('aria-pressed', 'false');
    chip.addEventListener('click', () => ask(Number(chip.dataset.askChip)));
  });

  // The conversation opens itself the first time it scrolls into view.
  ScrollTrigger.create({
    trigger: section.querySelector('.ask-chat'),
    start: 'top 70%',
    once: true,
    onEnter: () => { ask(0); },
  });

  // Chips cascade in.
  gsap.from(chips, {
    y: 22, opacity: 0, duration: 0.6, ease: 'back.out(1.6)', stagger: 0.04,
    scrollTrigger: { trigger: chipsWrap, start: 'top 90%', once: true },
  });

  // 3D question mark: spins with scroll, floats, and leans toward the pointer.
  if (glyph) {
    gsap.fromTo(glyph, { rotationY: -40 * (rtl ? -1 : 1) }, {
      rotationY: 320 * (rtl ? -1 : 1),
      ease: 'none',
      scrollTrigger: { trigger: section, start: 'top bottom', end: 'bottom top', scrub: 1 },
    });
    // The idle float only runs while the glyph is on screen.
    const float = gsap.to(glyph, { y: -14, duration: 2.4, ease: 'sine.inOut', yoyo: true, repeat: -1, paused: true });
    if ('IntersectionObserver' in window) {
      new IntersectionObserver(([entry]) => (entry.isIntersecting ? float.play() : float.pause())).observe(glyph);
    } else {
      float.play();
    }
    if (finePointer) {
      const rx = gsap.quickTo(glyph, 'rotationX', { duration: 0.9, ease: 'power3.out' });
      section.addEventListener('pointermove', (e) => rx(((e.clientY / window.innerHeight) - 0.5) * -30));
      section.addEventListener('pointerleave', () => rx(0));
    }
  }
}
