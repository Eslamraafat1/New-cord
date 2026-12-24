/* Cord Assistant: a tap-only quick navigator. The launcher opens a dialog
   (floating panel on desktop, bottom sheet on phones) with shortcuts and a
   two-level drill-down into the site's pages. GSAP choreographs the views
   when the motion bundle has exposed it; everything works without it. */
(() => {
  'use strict';

  const root = document.getElementById('cord-concierge');
  if (!root || root.dataset.ccReady) return;
  root.dataset.ccReady = '1';

  const $ = (selector, scope = root) => scope.querySelector(selector);
  const $$ = (selector, scope = root) => Array.from(scope.querySelectorAll(selector));

  const launcher = $('[data-cc-launcher]');
  const panel = $('[data-cc-panel]');
  const body = $('[data-cc-body]');
  const scrim = $('[data-cc-scrim]');
  const foot = $('.cc-foot');
  if (!launcher || !panel || !body || !scrim) return;

  const views = new Map($$('[data-cc-view]').map((view) => [view.dataset.ccView, view]));
  const rtl = document.documentElement.dir === 'rtl';
  const reducedQuery = window.matchMedia('(prefers-reduced-motion: reduce)');
  const sheetQuery = window.matchMedia('(max-width: 600px)');
  const finePointer = window.matchMedia('(hover: hover) and (pointer: fine)').matches;
  const FORWARD = rtl ? 'ArrowLeft' : 'ArrowRight';
  const BACKWARD = rtl ? 'ArrowRight' : 'ArrowLeft';

  let isOpen = false;
  let current = 'home';
  let returnFocus = null;
  let resetTimer = 0;
  let heldLenis = null;

  const motion = () => (reducedQuery.matches ? null : (window.cordMotion && window.cordMotion.gsap) || window.gsap || null);
  const lenis = () => window.cordLenis || null;
  const isShown = (el) => !el.closest('[hidden]') && el.getClientRects().length > 0;
  const navItems = () => [...$$('[data-cc-item]', views.get(current)), ...(foot ? $$('[data-cc-item]', foot) : [])].filter(isShown);
  const focusables = () => $$('a[href], button:not([disabled])', panel).filter(isShown);
  const focusEl = (el) => el && el.focus({ preventScroll: true });

  /* ---------- Current page ---------- */
  const pathOf = (href) => {
    try {
      const url = new URL(href, window.location.href);
      if (url.origin !== window.location.origin) return null;
      return decodeURIComponent(url.pathname).toLowerCase().replace(/\/+$/, '') || '/';
    } catch (error) {
      return null;
    }
  };

  const markCurrent = () => {
    const here = pathOf(window.location.href);
    const roots = new Set(['/', pathOf(root.dataset.home)]);
    const parent = root.dataset.parent ? pathOf(root.dataset.parent) : null;
    let best = null;
    $$('a[data-cc-link]').forEach((link) => {
      const path = pathOf(link.href);
      if (!path) return;
      const exact = path === here;
      const inside = !exact && (path === parent || (!roots.has(path) && here.startsWith(`${path}/`)));
      if (!exact && !inside) return;
      link.classList.add(exact ? 'is-current' : 'is-inside');
      if (exact) link.setAttribute('aria-current', 'page');
      const score = exact ? Infinity : path.length;
      if (!best || score > best.score) best = { link, score };
      const view = link.closest('[data-cc-view]');
      const opener = view && view.dataset.ccView !== 'home' ? $(`[data-cc-open="${view.dataset.ccView}"]`) : null;
      if (opener) opener.classList.add('has-current');
    });
    const chip = $('[data-cc-here]');
    const label = best && (best.link.dataset.ccName || ($('[data-cc-label]', best.link) || best.link).textContent.trim());
    if (chip && label) {
      const prefix = $('[data-cc-here-prefix]');
      if (prefix && best.score !== Infinity && prefix.dataset.inside) prefix.textContent = prefix.dataset.inside;
      $('[data-cc-here-label]').textContent = label;
      chip.hidden = false;
    }
  };

  /* ---------- Copy that depends on the visitor ---------- */
  const greet = $('[data-cc-greet]');
  if (greet) {
    const hour = new Date().getHours();
    const key = hour >= 5 && hour < 12 ? 'morning' : hour >= 12 && hour < 17 ? 'afternoon' : 'evening';
    greet.textContent = greet.dataset[key] || greet.textContent;
  }
  const isMac = /Mac|iPhone|iPad|iPod/i.test(navigator.userAgentData ? navigator.userAgentData.platform : navigator.platform || navigator.userAgent);
  $$('[data-cc-shortcut]').forEach((kbd) => { kbd.textContent = isMac ? '⌘ K' : 'Ctrl K'; });

  /* ---------- Choreography ---------- */
  const reveal = (scope, delay = 0) => {
    const gsap = motion();
    if (!gsap) return;
    const targets = $$('[data-cc-anim]', scope).filter(isShown);
    if (!targets.length) return;
    // Opacity only (never visibility) so items stay focusable mid-animation.
    gsap.killTweensOf(targets);
    gsap.fromTo(targets, { y: 14, opacity: 0 }, {
      y: 0, opacity: 1, duration: 0.5, delay, stagger: 0.035, ease: 'power3.out', clearProps: 'transform,opacity',
    });
  };

  const showView = (name, focusTarget) => {
    const next = views.get(name);
    const prev = views.get(current);
    if (!next || next === prev) return;
    const gsap = motion();
    const startHeight = body.offsetHeight;
    prev.hidden = true;
    next.hidden = false;
    current = name;
    body.scrollTop = 0;

    if (gsap) {
      const direction = (name === 'home' ? -1 : 1) * (rtl ? -1 : 1);
      gsap.killTweensOf([body, next]);
      body.classList.add('is-morphing');
      gsap.fromTo(body, { height: startHeight }, {
        height: body.offsetHeight, duration: 0.45, ease: 'power3.inOut', clearProps: 'height',
        onComplete: () => body.classList.remove('is-morphing'),
      });
      gsap.fromTo(next, { x: 26 * direction }, { x: 0, duration: 0.55, ease: 'power3.out', clearProps: 'transform' });
      reveal(next, 0.03);
    }

    focusEl(focusTarget || $$('[data-cc-item]', next).find((el) => !el.hasAttribute('data-cc-back')));
  };

  const goBack = () => {
    if (current === 'home') return;
    showView('home', $(`[data-cc-open="${current}"]`));
  };

  const resetToHome = () => {
    views.forEach((view, name) => { view.hidden = name !== 'home'; });
    current = 'home';
    body.scrollTop = 0;
  };

  /* ---------- Open / close ---------- */
  const open = () => {
    // The mobile menu hides every floating widget, so never open underneath it.
    if (isOpen || document.documentElement.classList.contains('cx-menu-open')) return;
    isOpen = true;
    window.clearTimeout(resetTimer);
    const active = document.activeElement;
    returnFocus = active instanceof HTMLElement && active !== document.body ? active : launcher;
    panel.removeAttribute('inert');
    root.classList.add('is-open');
    launcher.setAttribute('aria-expanded', 'true');
    const scroller = lenis();
    if (scroller && !scroller.isStopped) {
      scroller.stop();
      heldLenis = scroller;
    }
    reveal($('.cc-head'), 0.06);
    reveal(views.get(current), 0.12);
    window.requestAnimationFrame(() => focusEl(navItems()[0] || panel));
  };

  const close = ({ restoreFocus = true, instant = false } = {}) => {
    if (!isOpen) return;
    isOpen = false;
    if (instant) root.classList.add('cc-instant');
    root.classList.remove('is-open');
    launcher.setAttribute('aria-expanded', 'false');
    panel.setAttribute('inert', '');
    panel.style.transform = '';
    scrim.style.opacity = '';
    // Resume smooth scrolling only if this dialog paused it (another overlay may own it).
    if (heldLenis) {
      heldLenis.start();
      heldLenis = null;
    }
    if (restoreFocus) focusEl(returnFocus && document.contains(returnFocus) ? returnFocus : launcher);
    resetTimer = window.setTimeout(resetToHome, instant ? 0 : 550);
    if (instant) window.requestAnimationFrame(() => window.requestAnimationFrame(() => root.classList.remove('cc-instant')));
  };

  launcher.addEventListener('click', () => (isOpen ? close() : open()));
  scrim.addEventListener('click', () => close());
  // Keep the page still behind the dialog even when Lenis is not running.
  ['wheel', 'touchmove'].forEach((type) => scrim.addEventListener(type, (event) => event.preventDefault(), { passive: false }));

  panel.addEventListener('click', (event) => {
    const target = event.target instanceof Element ? event.target : null;
    if (!target) return;
    const opener = target.closest('[data-cc-open]');
    if (opener) { showView(opener.dataset.ccOpen); return; }
    if (target.closest('[data-cc-back]')) { goBack(); return; }
    if (target.closest('[data-cc-close]')) { close(); return; }
    const link = target.closest('a[data-cc-link]');
    if (!link || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
    if (link.getAttribute('aria-current') === 'page') {
      event.preventDefault();
      close();
      return;
    }
    link.classList.add('is-going');
  });

  /* ---------- Keyboard ---------- */
  document.addEventListener('keydown', (event) => {
    // event.code matches the physical K key on any layout (an Arabic layout sends key 'ن').
    if ((event.metaKey || event.ctrlKey) && !event.altKey && !event.shiftKey && ((event.key || '').toLowerCase() === 'k' || event.code === 'KeyK')) {
      const target = event.target instanceof Element ? event.target : null;
      if (target && target.closest('textarea, [contenteditable=""], [contenteditable="true"]')) return;
      event.preventDefault();
      if (isOpen) close();
      else open();
      return;
    }
    if (isOpen && event.key === 'Escape') {
      event.preventDefault();
      close();
    }
  });

  panel.addEventListener('keydown', (event) => {
    const { key } = event;
    if (key === 'Tab') {
      const list = focusables();
      if (!list.length) return;
      const first = list[0];
      const last = list[list.length - 1];
      if (event.shiftKey && document.activeElement === first) { event.preventDefault(); focusEl(last); }
      else if (!event.shiftKey && document.activeElement === last) { event.preventDefault(); focusEl(first); }
      return;
    }
    const items = navItems();
    if (!items.length) return;
    const index = items.indexOf(document.activeElement);
    const move = (to) => {
      event.preventDefault();
      focusEl(items[(to + items.length) % items.length]);
    };
    const opener = document.activeElement && document.activeElement.closest ? document.activeElement.closest('[data-cc-open]') : null;

    if (key === 'ArrowDown') move(index + 1);
    else if (key === 'ArrowUp') move(index < 0 ? items.length - 1 : index - 1);
    else if (key === 'Home') move(0);
    else if (key === 'End') move(items.length - 1);
    else if (key === FORWARD) {
      if (opener) { event.preventDefault(); showView(opener.dataset.ccOpen); }
      else if (current === 'home') move(index + 1);
    } else if (key === BACKWARD) {
      if (current !== 'home') { event.preventDefault(); goBack(); }
      else move(index < 0 ? items.length - 1 : index - 1);
    } else if (key === 'Backspace' && current !== 'home') {
      event.preventDefault();
      goBack();
    }
  });

  document.addEventListener('focusin', (event) => {
    if (isOpen && !panel.contains(event.target) && event.target !== launcher) focusEl(focusables()[0]);
  });

  /* ---------- Bottom sheet: drag down to dismiss ---------- */
  let drag = null;
  const endDrag = (event) => {
    if (!drag || event.pointerId !== drag.id) return;
    const shouldClose = drag.dy > Math.min(140, panel.offsetHeight * 0.28) || drag.velocity > 0.55;
    drag = null;
    panel.classList.remove('is-dragging');
    panel.style.transform = '';
    scrim.style.opacity = '';
    if (shouldClose) close();
  };
  $$('[data-cc-drag]').forEach((zone) => {
    zone.addEventListener('pointerdown', (event) => {
      if (!isOpen || !sheetQuery.matches || event.button > 0) return;
      if (event.target instanceof Element && event.target.closest('a, button')) return;
      drag = { id: event.pointerId, y: event.clientY, lastY: event.clientY, lastT: performance.now(), dy: 0, velocity: 0 };
      panel.classList.add('is-dragging');
      zone.setPointerCapture(event.pointerId);
    });
    zone.addEventListener('pointermove', (event) => {
      if (!drag || event.pointerId !== drag.id) return;
      const now = performance.now();
      drag.velocity = (event.clientY - drag.lastY) / Math.max(1, now - drag.lastT);
      drag.lastY = event.clientY;
      drag.lastT = now;
      const raw = event.clientY - drag.y;
      drag.dy = raw > 0 ? raw : raw / 6; // rubber-band when pulled upwards
      panel.style.transform = `translate3d(0, ${drag.dy}px, 0)`;
      scrim.style.opacity = String(Math.max(0, 1 - Math.max(0, drag.dy) / (panel.offsetHeight || 1)));
    });
    zone.addEventListener('pointerup', endDrag);
    zone.addEventListener('pointercancel', endDrag);
  });

  /* ---------- Tactile glow on shortcut tiles ---------- */
  if (finePointer) {
    panel.addEventListener('pointermove', (event) => {
      const tile = event.target instanceof Element ? event.target.closest('.cc-tile') : null;
      if (!tile) return;
      const rect = tile.getBoundingClientRect();
      tile.style.setProperty('--mx', `${event.clientX - rect.left}px`);
      tile.style.setProperty('--my', `${event.clientY - rect.top}px`);
    }, { passive: true });
  }

  /* ---------- Lifecycle ---------- */
  window.addEventListener('pageshow', (event) => {
    if (!event.persisted) return;
    $$('.is-going').forEach((el) => el.classList.remove('is-going'));
    close({ restoreFocus: false, instant: true });
  });

  // Bring the launcher in once the page loader has cleared.
  const showLauncher = () => root.classList.add('is-ready');
  const loader = document.getElementById('cordLoader');
  if (!loader || !loader.parentNode) {
    window.setTimeout(showLauncher, 350);
  } else {
    const observer = new MutationObserver(() => {
      if (document.getElementById('cordLoader')) return;
      observer.disconnect();
      window.setTimeout(showLauncher, 150);
    });
    observer.observe(loader.parentNode, { childList: true });
    window.setTimeout(() => { observer.disconnect(); showLauncher(); }, 4500);
  }

  markCurrent();
})();
