import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

const pad = (n) => String(n).padStart(2, '0');

// Homepage newsroom: a breaking-news ticker plus a pinned "control room".
// Scrolling steps through the stories: the headline in the index lights up
// and the screen wipes to that story's image. Hidden states live in CSS
// classes (not inline opacity) so the global reveal safety-net can't undo them.
export function initNewsroom({ reduced, rtl, finePointer }) {
  const section = document.querySelector('[data-newsroom]');
  if (!section) return;
  const stage = section.querySelector('.nr-stage');
  const items = [...section.querySelectorAll('[data-nr-item]')];
  const shots = [...section.querySelectorAll('[data-nr-shot]')];
  const current = section.querySelector('[data-nr-current]');
  const bignum = section.querySelector('[data-nr-bignum]');
  const rail = section.querySelector('[data-nr-rail]');
  const screen = section.querySelector('.nr-screen__frame');
  const count = items.length;
  let active = 0;

  const ticker = section.querySelector('.nr-ticker__track');
  if (reduced) {
    section.classList.add('is-static');
    return;
  }

  // Ticker: endless loop whose speed reacts to scroll velocity. It only runs
  // while the strip is on screen (no style writes once it scrolls away).
  let tickerTween = null;
  if (ticker) {
    tickerTween = gsap.fromTo(ticker, { xPercent: rtl ? -50 : 0 }, { xPercent: rtl ? 0 : -50, ease: 'none', duration: 38, repeat: -1, paused: true });
    if ('IntersectionObserver' in window) {
      new IntersectionObserver(([entry]) => (entry.isIntersecting ? tickerTween.play() : tickerTween.pause())).observe(ticker.parentElement);
    } else {
      tickerTween.play();
    }
    ScrollTrigger.create({
      trigger: section,
      start: 'top bottom',
      end: 'bottom top',
      onUpdate: (self) => {
        const boost = Math.min(6, 1 + Math.abs(self.getVelocity()) / 400);
        if (boost > tickerTween.timeScale()) tickerTween.timeScale(boost);
        gsap.to(tickerTween, { timeScale: 1, duration: 1.2, ease: 'power2.out', overwrite: true });
      },
    });
  }

  const setActive = (next, instant = false) => {
    if (next === active || next < 0 || next >= count) return;
    const forward = next > active;
    const prevShot = shots[active];
    const nextShot = shots[next];
    if (section.classList.contains('is-pinned')) items.forEach((item, i) => item.classList.toggle('is-active', i === next));
    shots.forEach((shot) => shot.classList.remove('is-leaving'));
    prevShot?.classList.remove('is-active');
    prevShot?.classList.add('is-leaving');
    nextShot?.classList.add('is-active');
    if (nextShot && !instant) {
      gsap.killTweensOf([nextShot, nextShot.querySelector('img')]);
      gsap.fromTo(nextShot,
        { clipPath: forward ? 'inset(100% 0% 0% 0%)' : 'inset(0% 0% 100% 0%)' },
        { clipPath: 'inset(0% 0% 0% 0%)', duration: 0.9, ease: 'expo.out', onComplete: () => prevShot?.classList.remove('is-leaving') });
      gsap.fromTo(nextShot.querySelector('img'), { scale: 1.35, yPercent: forward ? 8 : -8 }, { scale: 1.06, yPercent: 0, duration: 1.2, ease: 'expo.out' });
    }
    if (current) current.textContent = pad(next + 1);
    if (bignum) {
      gsap.timeline()
        .to(bignum, { yPercent: forward ? -40 : 40, opacity: 0, duration: 0.22, ease: 'power2.in' })
        .add(() => { bignum.textContent = pad(next + 1); })
        .fromTo(bignum, { yPercent: forward ? 40 : -40, opacity: 0 }, { yPercent: 0, opacity: 1, duration: 0.5, ease: 'expo.out' });
    }
    active = next;
  };

  // Hover / focus previews a story without moving the page.
  items.forEach((item, i) => {
    item.addEventListener('focusin', () => setActive(i));
    if (finePointer) item.addEventListener('pointerenter', () => setActive(i));
  });

  // Screen tilts toward the pointer.
  if (finePointer && screen) {
    const rx = gsap.quickTo(screen, 'rotationX', { duration: 0.8, ease: 'power3.out' });
    const ry = gsap.quickTo(screen, 'rotationY', { duration: 0.8, ease: 'power3.out' });
    const wrap = section.querySelector('.nr-screen');
    wrap.addEventListener('pointermove', (e) => {
      const r = wrap.getBoundingClientRect();
      rx(((e.clientY - r.top) / r.height - 0.5) * -10);
      ry(((e.clientX - r.left) / r.width - 0.5) * 12);
    });
    wrap.addEventListener('pointerleave', () => { rx(0); ry(0); });
  }

  const mm = gsap.matchMedia();

  mm.add('(min-width: 1000px)', () => {
    section.classList.add('is-pinned');
    const ghost = section.querySelector('.nr-ghost span');
    const tl = gsap.timeline({
      scrollTrigger: {
        trigger: section,
        start: 'top top',
        end: () => `+=${Math.max(1, count) * 75}%`,
        pin: stage,
        scrub: 0.5,
        anticipatePin: 1,
        refreshPriority: 5,
        onUpdate: (self) => {
          setActive(Math.min(count - 1, Math.floor(self.progress * count)));
          if (rail) rail.style.transform = `scaleX(${self.progress})`;
        },
        onLeaveBack: () => setActive(0),
      },
    });
    if (ghost) tl.fromTo(ghost, { xPercent: 0 }, { xPercent: rtl ? 30 : -30, ease: 'none' }, 0);

    // Entrance: title rises out of its mask, list rows stagger in.
    const intro = gsap.timeline({ scrollTrigger: { trigger: section, start: 'top 75%', once: true } });
    intro.from(section.querySelector('.nr-title'), { yPercent: 110, duration: 1, ease: 'expo.out' })
      .from(items, { x: rtl ? 60 : -60, autoAlpha: 0, duration: 0.8, ease: 'expo.out', stagger: 0.1, clearProps: 'transform,opacity,visibility' }, 0.15)
      .from(section.querySelector('.nr-screen'), { clipPath: 'inset(12% 12% 12% 12% round 40px)', duration: 1.2, ease: 'expo.out', clearProps: 'clipPath' }, 0.1);

    return () => section.classList.remove('is-pinned');
  });

  mm.add('(max-width: 999px)', () => {
    items.forEach((item) => {
      item.classList.add('is-active');
      const media = item.querySelector('.nr-item__media');
      gsap.from(media, {
        clipPath: 'inset(0% 0% 100% 0%)',
        duration: 1.1,
        ease: 'expo.out',
        clearProps: 'clipPath',
        scrollTrigger: { trigger: item, start: 'top 85%', once: true },
      });
      gsap.fromTo(media.querySelector('img'), { yPercent: -8 }, {
        yPercent: 8,
        ease: 'none',
        scrollTrigger: { trigger: item, start: 'top bottom', end: 'bottom top', scrub: true },
      });
    });
  });
}
