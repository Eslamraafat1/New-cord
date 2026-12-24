// Run `fn` once the first-visit preloader (partials/loader) has lifted. On later
// pages (html.cord-seen) and with reduced motion the loader is removed before
// first paint, so `fn` runs straight away. A timer backs up the event.
export function afterLoader(fn) {
  const loader = document.getElementById('cordLoader');
  if (!loader || loader.classList.contains('is-done')) {
    fn();
    return;
  }
  let fired = false;
  const go = () => {
    if (fired) return;
    fired = true;
    fn();
  };
  window.addEventListener('cord:loaded', go, { once: true });
  setTimeout(go, 4200);
}
