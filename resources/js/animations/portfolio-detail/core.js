// Shared behaviour for every portfolio detail layout: entrances, the image
// lightbox / video player, link copying and offscreen animation pausing.

/** Run `fn` once the first-visit preloader has lifted (or right away). */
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

/** Hero items enter together after the loader; the rest as they scroll in. */
export function initEntrances(root, reduced) {
  const hero = root.querySelector('[data-pd-hero]');
  const heroItems = hero ? [...hero.querySelectorAll('[data-pd-rv]')] : [];
  const titles = [...root.querySelectorAll('[data-pd-title]')];
  const rest = [...root.querySelectorAll('[data-pd-rv], [data-pd-palette]')].filter((el) => !heroItems.includes(el));

  if (reduced) {
    [...heroItems, ...rest, ...titles].forEach((el) => el.classList.add('is-in', 'is-done'));
    return;
  }

  whenReady(() => {
    titles.forEach((title) => {
      title.classList.add('is-in');
      const words = title.querySelectorAll('.pd-mw').length;
      setTimeout(() => title.classList.add('is-done'), 1300 + words * 55);
    });
    heroItems.forEach((el, i) => {
      el.style.setProperty('--i', i + 2);
      el.classList.add('is-in');
    });
  });

  if (!('IntersectionObserver' in window)) {
    rest.forEach((el) => el.classList.add('is-in'));
    return;
  }
  const io = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
      if (!entry.isIntersecting) return;
      entry.target.classList.add('is-in');
      io.unobserve(entry.target);
    });
  }, { rootMargin: '0px 0px -8% 0px', threshold: 0.06 });
  rest.forEach((el) => io.observe(el));
}

/** Toggle .is-off on animated stages that leave the viewport (CSS pauses loops). */
export function pauseOffscreen(root) {
  if (!('IntersectionObserver' in window)) return;
  const io = new IntersectionObserver((entries) => {
    entries.forEach((entry) => entry.target.classList.toggle('is-off', !entry.isIntersecting));
  });
  root.querySelectorAll('[data-pd-hero], .pd-board, .pd-cta').forEach((el) => io.observe(el));
}

let toastEl;
let toastTimer;
export function toast(message) {
  if (!message) return;
  if (!toastEl) {
    toastEl = document.createElement('div');
    toastEl.className = 'pd-toast';
    toastEl.setAttribute('role', 'status');
    document.body.appendChild(toastEl);
  }
  toastEl.textContent = message;
  toastEl.classList.add('is-on');
  clearTimeout(toastTimer);
  toastTimer = setTimeout(() => toastEl.classList.remove('is-on'), 1800);
}

export async function copyText(text) {
  try {
    await navigator.clipboard.writeText(text);
    return true;
  } catch {
    const area = document.createElement('textarea');
    area.value = text;
    area.setAttribute('readonly', '');
    area.style.cssText = 'position:fixed;opacity:0;pointer-events:none';
    document.body.appendChild(area);
    area.select();
    let ok = false;
    try { ok = document.execCommand('copy'); } catch { ok = false; }
    area.remove();
    return ok;
  }
}

export function initCopyLinks(root) {
  root.querySelectorAll('[data-pd-copy]').forEach((button) => {
    button.addEventListener('click', async () => {
      if (!(await copyText(button.dataset.pdCopy))) return;
      button.classList.add('is-copied');
      toast(button.dataset.done);
      setTimeout(() => button.classList.remove('is-copied'), 1800);
    });
  });
}

/** YouTube embed (privacy-enhanced domain, autoplay after a user click). */
export function youtubeFrame(id, title) {
  const frame = document.createElement('iframe');
  frame.src = `https://www.youtube-nocookie.com/embed/${encodeURIComponent(id)}?autoplay=1&rel=0&playsinline=1`;
  frame.title = title || 'Video';
  frame.allow = 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share';
  frame.allowFullscreen = true;
  frame.referrerPolicy = 'strict-origin-when-cross-origin';
  return frame;
}

/** One <dialog> for full-size images and the video player. */
export function createViewer(rtl) {
  let dialog;
  let stage;
  let opener;
  let onClose = null;

  const build = () => {
    dialog = document.createElement('dialog');
    dialog.className = 'pd-lightbox';
    dialog.setAttribute('aria-label', rtl ? 'عارض الوسائط' : 'Media viewer');
    const close = document.createElement('button');
    close.type = 'button';
    close.className = 'pd-lightbox__close';
    close.setAttribute('aria-label', rtl ? 'إغلاق' : 'Close');
    close.textContent = '×';
    stage = document.createElement('div');
    stage.className = 'pd-lightbox__stage';
    dialog.append(close, stage);
    document.body.appendChild(dialog);
    dialog.addEventListener('click', (event) => {
      if (event.target === dialog || event.target === stage || event.target.closest('.pd-lightbox__close') || event.target.classList.contains('pd-lightbox__img')) dialog.close();
    });
    dialog.addEventListener('close', () => {
      stage.replaceChildren();
      window.cordLenis?.start();
      document.documentElement.style.removeProperty('overflow');
      const done = onClose;
      onClose = null;
      done?.();
      opener?.focus({ preventScroll: true });
    });
  };

  const open = (node, options = {}) => {
    if (!dialog) build();
    opener = document.activeElement;
    onClose = options.onClose || null;
    stage.replaceChildren(node);
    window.cordLenis?.stop();
    document.documentElement.style.overflow = 'hidden';
    if (typeof dialog.showModal === 'function') dialog.showModal();
    else dialog.setAttribute('open', '');
  };

  return {
    image(src, alt) {
      const img = new Image();
      img.className = 'pd-lightbox__img';
      img.alt = alt || '';
      img.decoding = 'async';
      img.src = src;
      open(img);
    },
    video(id, { vertical = false, title = '', onClose: closed } = {}) {
      const box = document.createElement('div');
      box.className = `pd-lightbox__video${vertical ? ' is-vertical' : ''}`;
      box.appendChild(youtubeFrame(id, title));
      open(box, { onClose: closed });
    },
  };
}

/** Wire zoomable images and "play" buttons to the shared viewer. */
export function initViewerTriggers(root, viewer, rtl) {
  root.querySelectorAll('img[data-pd-zoom]').forEach((img) => {
    img.setAttribute('role', 'button');
    img.tabIndex = 0;
    img.setAttribute('aria-label', `${rtl ? 'تكبير:' : 'Enlarge:'} ${img.alt || ''}`.trim());
    const show = () => viewer.image(img.currentSrc || img.src, img.alt);
    img.addEventListener('click', show);
    img.addEventListener('keydown', (event) => {
      if (event.key !== 'Enter' && event.key !== ' ') return;
      event.preventDefault();
      show();
    });
  });
  root.querySelectorAll('[data-pd-zoom-src]').forEach((button) => {
    button.addEventListener('click', () => viewer.image(button.dataset.pdZoomSrc, button.querySelector('img')?.alt));
  });
}

/** Refresh ScrollTrigger once late images settle the layout. */
export function refreshOnImages(root, ScrollTrigger) {
  let timer;
  const refresh = () => {
    clearTimeout(timer);
    timer = setTimeout(() => ScrollTrigger.refresh(), 150);
  };
  root.querySelectorAll('img').forEach((img) => {
    if (!img.complete) img.addEventListener('load', refresh, { once: true });
  });
}
