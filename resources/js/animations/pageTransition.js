// Navigation feedback for the single loading experience. Pages switch through a
// CSS cross-document View Transition (master layout), so nothing here delays a
// navigation: while the next document is on its way, a thin copper line grows
// along the top edge (styled in the master layout, visible only after 150ms).
const SKIP_EXT = /\.(pdf|jpe?g|png|gif|webp|svg|zip|rar|docx?|xlsx?|mp4|mp3)$/i;

export function initPageTransition() {
  const html = document.documentElement;
  const bar = document.createElement('div');
  bar.className = 'cord-nav-progress';
  bar.setAttribute('aria-hidden', 'true');
  document.body.appendChild(bar);

  let timer = 0;
  const stop = () => {
    clearTimeout(timer);
    html.classList.remove('is-navigating');
  };
  const start = () => {
    html.classList.add('is-navigating');
    clearTimeout(timer);
    timer = setTimeout(stop, 12000); // the navigation never committed (download, 204, ...)
  };

  const isPageLink = (event) => {
    if (event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return false;
    const link = event.target.closest('a[href]');
    if (!link || link.hasAttribute('download') || (link.target && link.target !== '_self')) return false;
    let url;
    try { url = new URL(link.href, window.location.href); } catch { return false; }
    if (url.origin !== window.location.origin || SKIP_EXT.test(url.pathname)) return false;
    return url.pathname !== window.location.pathname || url.search !== window.location.search;
  };

  // Decide after dispatch so handlers that cancel the default (menus, anchors,
  // the concierge) are respected whatever order they were registered in.
  document.addEventListener('click', (event) => {
    if (!isPageLink(event)) return;
    setTimeout(() => { if (!event.defaultPrevented) start(); });
  });
  document.addEventListener('submit', (event) => {
    if (event.target.target && event.target.target !== '_self') return;
    setTimeout(() => { if (!event.defaultPrevented) start(); });
  });

  // Back/forward cache restores the page exactly as it was left.
  window.addEventListener('pageshow', (event) => { if (event.persisted) stop(); });
}
