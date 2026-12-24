import { whenReady } from '../core';

// SEO: the project's result climbs from the bottom of the list to the top,
// and a rail beside the write-up tracks reading progress.
export function seo({ root, gsap, ScrollTrigger, reduced }) {
  const list = root.querySelector('[data-pd-climb-list]');
  const climber = root.querySelector('[data-pd-climber]');
  const ghosts = list ? [...list.querySelectorAll('[data-pd-ghost]')] : [];

  if (list && climber && ghosts.length) {
    if (reduced) {
      list.prepend(climber);
    } else {
      whenReady(() => {
        const gap = parseFloat(getComputedStyle(list).rowGap) || 0;
        const shiftDown = climber.offsetHeight + gap;
        const rise = climber.offsetTop - ghosts[0].offsetTop;
        const tl = gsap.timeline({ delay: 0.9, defaults: { ease: 'power3.inOut' } });
        tl.fromTo(climber, { scale: 0.96 }, { scale: 1.03, duration: 0.35, ease: 'power2.out' })
          .to(climber, { y: -rise, duration: 1.8 }, 0.2);
        // Each result steps down as the climber passes it, bottom first.
        ghosts.slice().reverse().forEach((ghost, i) => {
          tl.to(ghost, { y: shiftDown, duration: 0.6 }, 0.25 + i * (1.4 / ghosts.length));
        });
        tl.to(climber, { scale: 1, duration: 0.5, ease: 'back.out(2)' });
      });
    }
  }

  const rail = root.querySelector('[data-pd-rail]');
  const story = root.querySelector('.pd-story--seo .pd-story__main');
  if (rail && story) {
    ScrollTrigger.create({
      trigger: story,
      start: 'top 70%',
      end: 'bottom 60%',
      onUpdate: ({ progress }) => rail.style.setProperty('--rp', progress.toFixed(3)),
    });
  }
}
