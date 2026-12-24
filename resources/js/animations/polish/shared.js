// Small helpers shared by the polish page modules.

/** Run `fn` once the first-visit preloader has lifted (or on the next frame). */
export function whenReady(fn) {
  const loader = document.getElementById('cordLoader');
  if (!loader || loader.classList.contains('is-done')) {
    requestAnimationFrame(() => fn());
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

/** Toggle `.is-paused` on elements while they are off screen (pauses CSS loops). */
export function pauseOffscreen(elements) {
  const list = [...elements].filter(Boolean);
  if (!list.length) return;
  if (!('IntersectionObserver' in window)) return;
  const io = new IntersectionObserver((entries) => {
    entries.forEach((entry) => entry.target.classList.toggle('is-paused', !entry.isIntersecting));
  }, { rootMargin: '80px 0px' });
  list.forEach((el) => io.observe(el));
}

/** Pointer-follow CSS variables (px) on an element, throttled to one write per frame. */
export function trackPointer(el, xVar, yVar, target = el) {
  let frame = 0;
  let px = 0;
  let py = 0;
  el.addEventListener('pointermove', (event) => {
    const rect = el.getBoundingClientRect();
    px = event.clientX - rect.left;
    py = event.clientY - rect.top;
    if (frame) return;
    frame = requestAnimationFrame(() => {
      frame = 0;
      target.style.setProperty(xVar, `${px}px`);
      target.style.setProperty(yVar, `${py}px`);
    });
  }, { passive: true });
}

/** Wrap each word of a plain-text heading in a clipping mask (Arabic words stay whole). */
export function maskWords(heading) {
  if (!heading || heading.querySelector('.svc-w')) return [];
  const words = heading.textContent.trim().split(/\s+/).filter(Boolean);
  heading.textContent = '';
  words.forEach((word, index) => {
    const outer = document.createElement('span');
    outer.className = 'svc-w';
    const inner = document.createElement('span');
    inner.className = 'svc-w__in';
    inner.style.setProperty('--w', index);
    inner.textContent = word;
    outer.appendChild(inner);
    heading.appendChild(outer);
    if (index < words.length - 1) heading.appendChild(document.createTextNode(' '));
  });
  return [...heading.querySelectorAll('.svc-w__in')];
}

export const pad = (n) => String(n).padStart(2, '0');
