// Editorial listings: cards wipe their media in as they enter the viewport,
// staggered by row, and the image drifts gently toward the cursor.
export function initEditorialGrid({ reduced }) {
  const cards = [...document.querySelectorAll('.editorial-listing .editorial-grid:not(.gallery-grid) > .editorial-card')];
  if (!cards.length) return;

  if (!reduced && 'IntersectionObserver' in window) {
    document.documentElement.classList.add('ed-js');
    let queue = [];
    let timer = 0;
    const flush = () => {
      queue.sort((a, b) => a.getBoundingClientRect().top - b.getBoundingClientRect().top || a.getBoundingClientRect().left - b.getBoundingClientRect().left);
      queue.forEach((card, i) => setTimeout(() => card.classList.add('is-in'), i * 110));
      queue = [];
      timer = 0;
    };
    const io = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (!entry.isIntersecting) return;
        io.unobserve(entry.target);
        queue.push(entry.target);
      });
      if (queue.length && !timer) timer = requestAnimationFrame(flush);
    }, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });
    cards.forEach((card) => io.observe(card));
    // Never leave media hidden (print, odd layouts, very tall cards).
    setTimeout(() => cards.forEach((card) => card.classList.add('is-in')), 6000);
  }

  if (reduced || !window.matchMedia('(hover: hover) and (pointer: fine)').matches) return;
  cards.forEach((card) => {
    const img = card.querySelector('.editorial-card__media img');
    if (!img) return;
    card.addEventListener('pointermove', (e) => {
      const r = card.getBoundingClientRect();
      const x = (e.clientX - r.left) / r.width - 0.5;
      const y = (e.clientY - r.top) / r.height - 0.5;
      img.style.translate = `${(x * -14).toFixed(1)}px ${(y * -10).toFixed(1)}px`;
    });
    card.addEventListener('pointerleave', () => { img.style.translate = '0px 0px'; });
  });
}
