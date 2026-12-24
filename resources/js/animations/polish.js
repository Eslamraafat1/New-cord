// polish.js — inner pages and small global components.
// Each page module is code-split and fetched only when its hook is on the page,
// so pages without a hook pay for nothing but these few selector checks.
export function initPolish(opts) {
  const svc = document.querySelector('[data-svc]');
  if (svc) import('./polish/service').then(({ initService }) => initService(svc, opts)).catch(() => {});

  const pages = document.querySelector('[data-polish]');
  if (pages) import('./polish/pages').then(({ initPages }) => initPages(pages, opts)).catch(() => {});
}
