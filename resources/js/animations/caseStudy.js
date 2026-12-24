// caseStudy.js — Case Studies listing ([data-csx]) and detail ([data-csd]).
// The page code lives in its own chunks and is fetched only on those pages.
// Entrance states are armed synchronously (classes, never inline opacity) so the
// hero never flashes visible -> hidden -> animated while the chunk loads.
export function initCaseStudy(opts = {}) {
  const list = document.querySelector('[data-csx]');
  const detail = document.querySelector('[data-csd]');
  if (!list && !detail) return;

  const root = list || detail;
  if (!opts.reduced) root.classList.add('is-armed');

  // If the chunk fails, throws, or stalls on a slow network, drop every armed
  // (hidden) state so the hero and the scroll reveals show as a static page.
  // The loader gives up after 4.2s, so the timer only fires once it is gone.
  let started = false;
  const fallback = () => {
    if (started) return;
    root.classList.remove('is-armed');
    root.classList.add('is-in');
  };
  if (!opts.reduced) setTimeout(fallback, 5000);

  const run = list
    ? import('./case-study/list.js').then(({ initCaseList }) => initCaseList(list, opts))
    : import('./case-study/detail.js').then(({ initCaseDetail }) => initCaseDetail(detail, opts));
  run.then(() => { started = true; }, fallback);
}
