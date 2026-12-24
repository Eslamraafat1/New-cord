// SPLIT: the pinned image settles from a slow zoom, the stamp turns with the
// scroll and the standfirst lights up word by word (whole words only).
export function split({ root, gsap, ScrollTrigger, reduced, isMobile }) {
  const hero = root.querySelector('[data-pd-hero]');
  const media = root.querySelector('[data-pd-split-media]');
  const stamp = root.querySelector('[data-pd-stamp] text');
  const ring = stamp?.querySelector('textPath');

  // Scale the ring label so it closes the circle exactly, whatever the locale or
  // category name (Arabic must not be stretched with textLength).
  if (ring) {
    const fit = () => {
      stamp.style.removeProperty('font-size');
      const used = ring.getComputedTextLength();
      const room = root.querySelector('#pd-stamp-path')?.getTotalLength() * 0.97;
      if (!used || !room) return;
      const size = parseFloat(getComputedStyle(stamp).fontSize) * (room / used);
      stamp.style.fontSize = `${Math.min(19, Math.max(8, size)).toFixed(2)}px`;
    };
    (document.fonts?.ready ?? Promise.resolve()).then(fit);
  }

  if (hero && media && !reduced) {
    gsap.fromTo(media, { '--zoom': 1.16 }, {
      '--zoom': 1,
      ease: 'none',
      scrollTrigger: { trigger: hero, start: 'top top', end: isMobile ? 'center top' : 'bottom bottom', scrub: true },
    });
    if (stamp) {
      gsap.to(stamp, {
        rotation: 360,
        svgOrigin: '100 100',
        ease: 'none',
        scrollTrigger: { trigger: hero, start: 'top top', end: 'bottom top', scrub: 0.8 },
      });
    }
  }

  const lede = root.querySelector('[data-pd-lit]');
  if (!lede || reduced) return;
  const words = [...lede.querySelectorAll('.pd-lw')];
  let lit = -1;
  ScrollTrigger.create({
    trigger: lede,
    start: 'top 88%',
    end: 'bottom 52%',
    onUpdate: ({ progress }) => {
      const count = Math.round(progress * words.length);
      if (count === lit) return;
      lit = count;
      words.forEach((word, i) => word.classList.toggle('is-lit', i < count));
    },
  });
}
