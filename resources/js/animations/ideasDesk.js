import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import { Draggable } from 'gsap/Draggable';
import { InertiaPlugin } from 'gsap/InertiaPlugin';

gsap.registerPlugin(ScrollTrigger, Draggable, InertiaPlugin);

// Scattered positions the clippings start from (as fractions of the desk),
// and the slight tilt each one keeps once it lands.
const SCATTER = [
  { x: -0.45, y: 0.42, r: -24, s: 0.78 },
  { x: 0.08, y: 0.62, r: 18, s: 0.72 },
  { x: 0.5, y: 0.38, r: -14, s: 0.8 },
  { x: -0.25, y: 0.7, r: 30, s: 0.7 },
];
const REST = [-3.5, 2.2, -1.6, 2.8];

// Homepage marketing news: a paper "editorial desk". Clippings tumble in from
// a scattered pile and pin themselves in a row as the page scrolls; once
// settled, each one can be picked up and thrown around (desktop only).
export function initIdeasDesk({ reduced, rtl, finePointer }) {
  const section = document.querySelector('[data-ideas]');
  if (!section) return;
  const clips = [...section.querySelectorAll('[data-clip]')];
  const papers = clips.map((clip) => clip.querySelector('.clip__paper'));
  const stamp = section.querySelector('.ideas-stamp');
  const desk = section.querySelector('.ideas-desk');
  const sign = rtl ? -1 : 1;

  if (reduced) {
    section.classList.add('is-static');
    return;
  }

  // The stamp keeps turning while it is on screen, faster while the page scrolls.
  const spin = stamp ? gsap.to(stamp.querySelector('svg'), { rotation: 360 * sign, duration: 22, ease: 'none', repeat: -1, paused: true }) : null;
  if (spin) {
    if ('IntersectionObserver' in window) {
      new IntersectionObserver(([entry]) => (entry.isIntersecting ? spin.play() : spin.pause())).observe(stamp);
    } else {
      spin.play();
    }
    ScrollTrigger.create({
      trigger: section,
      start: 'top bottom',
      end: 'bottom top',
      onUpdate: (self) => {
        const boost = Math.min(8, 1 + Math.abs(self.getVelocity()) / 300);
        if (boost > spin.timeScale()) spin.timeScale(boost);
        gsap.to(spin, { timeScale: 1, duration: 1.4, ease: 'power2.out', overwrite: true });
      },
    });
  }

  const mm = gsap.matchMedia();

  mm.add('(min-width: 1000px)', () => {
    section.classList.add('is-desk');
    const scatter = (i) => SCATTER[i % SCATTER.length];
    // The desk pins for a beat, but the clippings start tumbling in while the
    // section is still entering, so the stage never reads as an empty panel.
    const pin = ScrollTrigger.create({
      trigger: section,
      start: 'top top',
      end: '+=100%',
      pin: section.querySelector('.ideas-stage'),
      anticipatePin: 1,
      refreshPriority: -1,
      invalidateOnRefresh: true,
      onLeaveBack: () => gsap.to(papers, { x: 0, y: 0, rotation: 0, duration: 0.6, ease: 'power3.out' }),
    });
    const tl = gsap.timeline({
      defaults: { ease: 'power3.out' },
      scrollTrigger: {
        trigger: section,
        start: 'top 80%',
        // Settled two thirds of the way through the pin (refreshes after the pin).
        end: () => pin.start + (pin.end - pin.start) * 0.66,
        scrub: 0.8,
        refreshPriority: -2,
        invalidateOnRefresh: true,
      },
    });
    clips.forEach((clip, i) => {
      const s = scatter(i);
      tl.fromTo(clip, {
        x: () => s.x * desk.offsetWidth * sign,
        y: () => s.y * window.innerHeight,
        rotation: s.r * sign,
        scale: s.s,
      }, { x: 0, y: 0, rotation: REST[i % REST.length] * sign, scale: 1, duration: 1 }, i * 0.18);
    });
    tl.fromTo(section.querySelector('.ideas-title'), { scale: 1.35, transformOrigin: rtl ? '100% 50%' : '0% 50%' }, { scale: 1, duration: 1 }, 0);
    if (stamp) tl.fromTo(stamp, { scale: 0, rotation: -90 * sign }, { scale: 1, rotation: 0, duration: 0.7, ease: 'back.out(1.6)' }, 0.55);

    // Pick-up-and-throw clippings. A click without a drag still opens the link.
    let top = 10;
    const drags = finePointer ? Draggable.create(papers, {
      type: 'x,y',
      inertia: true,
      edgeResistance: 0.75,
      minimumMovement: 6,
      zIndexBoost: false,
      onPress() {
        this.applyBounds(section.querySelector('.ideas-stage'));
        top += 1;
        this.target.parentElement.style.zIndex = String(top);
        gsap.to(this.target, { scale: 1.04, rotation: (Math.random() - 0.5) * 6, boxShadow: '0 40px 70px rgba(3,26,43,.35)', duration: 0.25 });
      },
      onRelease() {
        gsap.to(this.target, { scale: 1, boxShadow: '0 18px 40px rgba(3,26,43,.18)', duration: 0.4 });
      },
      onClick() {
        const link = this.target;
        if (link.href) window.location.href = link.href;
      },
    }) : [];
    papers.forEach((paper) => paper.addEventListener('click', (e) => { if (drags.length) e.preventDefault(); }));

    return () => {
      section.classList.remove('is-desk');
      drags.forEach((d) => d.kill());
      gsap.set(papers, { clearProps: 'transform,boxShadow' });
    };
  });

  mm.add('(max-width: 999px)', () => {
    clips.forEach((clip, i) => {
      gsap.fromTo(clip, { y: 90, rotation: (i % 2 ? 9 : -9) * sign, opacity: 0 }, {
        y: 0,
        rotation: REST[i % REST.length] * sign * 0.6,
        opacity: 1,
        duration: 1,
        ease: 'back.out(1.4)',
        scrollTrigger: { trigger: clip, start: 'top 88%', once: true },
      });
    });
  });
}
