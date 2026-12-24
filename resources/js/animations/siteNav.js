import gsap from 'gsap';

// Floating capsule header: hover-intent mega panels on desktop, a sliding
// highlight behind the hovered link, current-page marking, hide-on-scroll,
// and a full-screen staggered menu on small screens.
export function initSiteNav({ reduced }) {
  initSkipLink({ reduced });
  const header = document.querySelector('[data-cx-header]');
  if (!header) return;
  const html = document.documentElement;
  const nav = header.querySelector('[data-cx-nav]');
  const list = header.querySelector('.cx-nav__list');
  const burger = header.querySelector('[data-cx-burger]');
  const items = [...header.querySelectorAll('.cx-item')];
  const desktop = window.matchMedia('(min-width: 1100px)');

  // Number the panel links for the staggered reveal.
  header.querySelectorAll('.cx-panel').forEach((panel) => {
    panel.querySelectorAll('a').forEach((a, k) => a.style.setProperty('--k', k));
  });

  // Mark the current page (and its parent group).
  const here = window.location.pathname.replace(/\/+$/, '') || '/';
  header.querySelectorAll('.cx-nav a[href]').forEach((a) => {
    let path;
    try { path = new URL(a.href).pathname.replace(/\/+$/, '') || '/'; } catch { return; }
    if (path === here) {
      a.classList.add('is-current');
      a.setAttribute('aria-current', 'page');
      a.closest('.cx-item')?.classList.add('is-current');
    }
  });

  const setOpen = (item, open) => {
    item.classList.toggle('is-open', open);
    item.querySelector('.cx-trigger')?.setAttribute('aria-expanded', String(open));
  };
  const closeAll = (except) => items.forEach((item) => { if (item !== except) setOpen(item, false); });
  const syncBackdrop = () => header.classList.toggle('has-panel', desktop.matches && items.some((i) => i.classList.contains('is-open')));

  // Hover intent (desktop) + click/tap (everywhere).
  items.forEach((item) => {
    let timer = 0;
    item.addEventListener('pointerenter', (e) => {
      if (!desktop.matches || e.pointerType === 'touch') return;
      clearTimeout(timer);
      timer = setTimeout(() => { closeAll(item); setOpen(item, true); syncBackdrop(); }, 70);
    });
    item.addEventListener('pointerleave', (e) => {
      if (!desktop.matches || e.pointerType === 'touch') return;
      clearTimeout(timer);
      timer = setTimeout(() => { setOpen(item, false); syncBackdrop(); }, 160);
    });
    item.querySelector('.cx-trigger').addEventListener('click', () => {
      const open = !item.classList.contains('is-open');
      closeAll(item);
      setOpen(item, open);
      syncBackdrop();
    });
  });

  document.addEventListener('click', (e) => {
    if (!e.target.closest('.cx-item')) { closeAll(); syncBackdrop(); }
  });

  // Sliding highlight behind the hovered top-level entry.
  const glow = document.createElement('span');
  glow.className = 'cx-nav__glow';
  glow.setAttribute('aria-hidden', 'true');
  list.prepend(glow);
  const moveGlow = (el) => {
    if (!desktop.matches || !el) return;
    const lr = list.getBoundingClientRect();
    const r = el.getBoundingClientRect();
    gsap.to(glow, { x: r.left - lr.left, width: r.width, opacity: 1, duration: reduced ? 0 : 0.45, ease: 'expo.out' });
  };
  list.querySelectorAll(':scope > .cx-link, :scope > .cx-item > .cx-trigger').forEach((el) => {
    el.addEventListener('pointerenter', () => moveGlow(el));
    el.addEventListener('focus', () => moveGlow(el));
  });
  list.addEventListener('pointerleave', () => gsap.to(glow, { opacity: 0, duration: 0.3 }));

  // Mobile full-screen menu.
  const setMenu = (open) => {
    html.classList.toggle('cx-menu-open', open);
    burger?.setAttribute('aria-expanded', String(open));
    if (window.cordLenis) open ? window.cordLenis.stop() : window.cordLenis.start();
    if (!open) closeAll();
  };
  burger?.addEventListener('click', () => setMenu(!html.classList.contains('cx-menu-open')));
  nav.querySelectorAll('a').forEach((a) => a.addEventListener('click', () => setMenu(false)));
  // Only touch the menu (and Lenis) when it is actually open, so Escape or a breakpoint
  // change never restarts smooth scrolling under the search palette or the assistant.
  const closeMenu = () => { if (html.classList.contains('cx-menu-open')) setMenu(false); };
  desktop.addEventListener?.('change', () => { closeMenu(); syncBackdrop(); });

  document.addEventListener('keydown', (e) => {
    if (e.key !== 'Escape') return;
    closeAll();
    syncBackdrop();
    closeMenu();
  });

  // Compact on scroll, slide away while reading down, return on the way up.
  let lastY = window.scrollY;
  let travel = 0;
  let dir = 0;
  const onScroll = () => {
    const y = window.scrollY;
    const d = Math.sign(y - lastY);
    if (d && d !== dir) { dir = d; travel = 0; }
    travel += Math.abs(y - lastY);
    header.classList.toggle('is-scrolled', y > 40);
    const busy = html.classList.contains('cx-menu-open') || items.some((i) => i.classList.contains('is-open'));
    if (y < 120 || busy || (dir < 0 && travel > 10)) header.classList.remove('is-hidden');
    else if (dir > 0 && travel > 30 && y > 220) header.classList.add('is-hidden');
    lastY = y;
  };
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();
}

// "Skip to content": move focus into the page (Lenis may cancel the native jump to
// the fragment, which would otherwise leave keyboard focus in the header).
function initSkipLink({ reduced }) {
  const link = document.querySelector('[data-skip-link]');
  const target = document.getElementById('page-content');
  if (!link || !target) return;
  link.addEventListener('click', (event) => {
    event.preventDefault();
    target.focus({ preventScroll: true });
    if (window.cordLenis) window.cordLenis.scrollTo(target, { offset: -100, duration: reduced ? 0 : 0.9 });
    else target.scrollIntoView({ block: 'start', behavior: reduced ? 'auto' : 'smooth' });
  });
}
