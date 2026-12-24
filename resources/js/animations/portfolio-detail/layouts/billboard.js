import { whenReady } from '../core';

// GOOGLE ADS: the query types itself into the search bar, then the billboard
// rises and its lamps switch on as it scrolls into view.
export function billboard({ root, gsap, reduced, rtl, isMobile }) {
  const query = root.querySelector('[data-pd-type]');
  if (query && !reduced) {
    const text = query.dataset.pdType;
    // Arabic is typed word by word so letters always stay joined.
    const parts = rtl ? text.split(/(\s+)/) : [...text];
    query.textContent = '';
    whenReady(() => {
      let i = 0;
      const step = () => {
        i += 1;
        query.textContent = parts.slice(0, i).join('');
        if (i < parts.length) setTimeout(step, rtl ? 160 : 55);
      };
      setTimeout(step, 700);
    });
  }

  const board = root.querySelector('[data-pd-board]');
  const rig = root.querySelector('[data-pd-board-rig]');
  if (!board || !rig || reduced) return;
  gsap.set(board, { '--pd-lit': 0 });
  const tl = gsap.timeline({
    scrollTrigger: { trigger: board, start: 'top 85%', end: isMobile ? 'top 30%' : 'center 55%', scrub: 0.6 },
  });
  tl.fromTo(rig, { scale: isMobile ? 0.94 : 0.84, rotationX: isMobile ? 0 : 12, y: 50, transformPerspective: 1400 }, { scale: 1, rotationX: 0, y: 0, ease: 'none' }, 0)
    .to(board, { '--pd-lit': 1, ease: 'power2.in' }, 0.35);
}
