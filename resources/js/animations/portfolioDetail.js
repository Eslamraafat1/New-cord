// Portfolio detail pages (articles/show). The per-discipline choreography lives
// in its own chunk, so every other page skips it entirely.
export function initPortfolioDetail(options) {
  const root = document.querySelector('[data-pd]');
  if (!root) return;
  // Hidden initial states are scoped to .is-live; set it now so content never
  // flashes in before its entrance, and drop it again if the chunk fails.
  if (!options.reduced) root.classList.add('is-live');
  import('./portfolio-detail/index.js')
    .then(({ runPortfolioDetail }) => runPortfolioDetail(root, options))
    .catch(() => root.classList.remove('is-live'));
}
