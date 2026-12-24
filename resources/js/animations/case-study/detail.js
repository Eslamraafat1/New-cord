// Case study detail: kinetic hero (masked words, scroll-swept fill, tilting
// media card), a pinned manifest stage (the case assembles from particles, then
// its statement lights up), sticky case file with chapter spy and reading ring,
// draggable screen filmstrips, click-to-load video and a lightbox.
import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import { whenReady, onVisible, magnetize, pad2, clamp } from './shared.js';

gsap.registerPlugin(ScrollTrigger);

export function initCaseDetail(root, { reduced, rtl, finePointer, isMobile }) {
  initHero(root, { reduced, rtl, finePointer });
  initManifest(root, { reduced, isMobile });
  initReveals(root, reduced);
  initFileCard(root);
  root.querySelectorAll('[data-csd-screens]').forEach((strip) => initStrip(strip, { reduced, rtl }));
  initVideos(root);
  initLightbox(root, { rtl });
  if (finePointer && !reduced) root.querySelectorAll('[data-csd-magnet]').forEach((btn) => magnetize(btn, 0.22));
  // This chunk loads after ScrollTrigger's own load refresh.
  ScrollTrigger.refresh();
}

/* ------------------------------------------------------------------ hero */
function initHero(root, { reduced, rtl, finePointer }) {
  const hero = root.querySelector('[data-csd-hero]');
  whenReady(() => root.classList.add('is-in'));
  if (!hero) return;
  onVisible(hero, (on) => hero.classList.toggle('is-off', !on));
  if (reduced) return;

  // The filled copy of the client name is uncovered as the reader scrolls.
  const name = hero.querySelector('[data-csd-client]');
  const fill = hero.querySelector('[data-csd-sweep]');
  if (name && fill) {
    const nameRtl = name.getAttribute('dir') === 'rtl';
    // Negative top/bottom insets keep tall ascenders and Arabic descenders (dots under ي) uncut.
    const from = nameRtl ? 'inset(-20% -2% -60% 100%)' : 'inset(-20% 100% -60% -2%)';
    gsap.fromTo(fill, { clipPath: from }, {
      clipPath: 'inset(-20% -2% -60% -2%)',
      ease: 'none',
      scrollTrigger: { trigger: name, start: 'top bottom', end: 'bottom 40%', scrub: 0.5 },
    });
    gsap.fromTo(name, { xPercent: 0 }, {
      xPercent: rtl ? 5 : -5,
      ease: 'none',
      scrollTrigger: { trigger: hero, start: 'top top', end: 'bottom top', scrub: 0.6 },
    });
  }
  const copy = hero.querySelector('.csd-hero__copy');
  if (copy) {
    gsap.fromTo(copy, { y: 0 }, {
      y: -50, ease: 'none', scrollTrigger: { trigger: hero, start: 'top top', end: 'bottom top', scrub: 0.6 },
    });
  }

  // Media card tilts toward the pointer; a soft glare follows it.
  const media = hero.querySelector('[data-csd-media]');
  const card = hero.querySelector('[data-csd-tilt]');
  if (finePointer && media && card) {
    const rx = gsap.quickTo(card, 'rotationX', { duration: 0.9, ease: 'power3.out' });
    const ry = gsap.quickTo(card, 'rotationY', { duration: 0.9, ease: 'power3.out' });
    media.addEventListener('pointermove', (event) => {
      const box = media.getBoundingClientRect();
      const x = (event.clientX - box.left) / box.width;
      const y = (event.clientY - box.top) / box.height;
      ry((x - 0.5) * 14);
      rx((0.5 - y) * 10);
      card.style.setProperty('--gx', `${(x * 100).toFixed(1)}%`);
      card.style.setProperty('--gy', `${(y * 100).toFixed(1)}%`);
    }, { passive: true });
    media.addEventListener('pointerleave', () => {
      rx(0);
      ry(0);
    });
  }
}

/* ------------------------------------------------------------------ reveals */
function initReveals(root, reduced) {
  const items = [...root.querySelectorAll('[data-csd-rv]')];
  if (reduced || !('IntersectionObserver' in window)) {
    items.forEach((el) => el.classList.add('is-shown'));
    return;
  }
  const io = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
      if (!entry.isIntersecting) return;
      entry.target.classList.add('is-shown');
      io.unobserve(entry.target);
    });
  }, { rootMargin: '0px 0px -8% 0px' });
  items.forEach((el) => io.observe(el));
}

/* ------------------------------------------------------------------ manifest */
// One scrubbed progress value drives the whole stage: particles swirl into the
// header image (0 - .4), hold, burst into a star field (.55 - .75) while the
// client line and the claim light up word by word. Hidden states are written as
// CSS custom properties, never inline opacity, so the global reveal safety net
// cannot undo them. Without WebGL the still image plays the same beats.
function initManifest(root, { reduced, isMobile }) {
  const section = root.querySelector('[data-csd-manifest]');
  if (!section) return;
  if (reduced) {
    section.classList.add('is-static');
    return;
  }
  const pin = section.querySelector('[data-csd-mf-pin]');
  const still = section.querySelector('[data-csd-mf-still]');
  const who = section.querySelector('[data-csd-mf-who]');
  const bar = section.querySelector('[data-csd-mf-bar]');
  const words = [...section.querySelectorAll('.csd-manifest__claim .csd-lit')];
  section.classList.add('is-live');

  const seg = (p, a, b) => clamp((p - a) / (b - a), 0, 1);
  const smooth = (t) => t * t * (3 - 2 * t);
  let forge = null;
  let progress = 0;
  const apply = (p) => {
    progress = p;
    const form = seg(p, 0, 0.4);
    const burst = seg(p, 0.55, 0.75);
    forge?.set(form, burst);
    if (still) {
      const f = smooth(form);
      const b = smooth(burst);
      still.style.setProperty('--s', (0.84 + 0.16 * f + 0.28 * b).toFixed(4));
      still.style.setProperty('--a', ((0.12 + 0.88 * f) * (1 - 0.86 * b)).toFixed(4));
    }
    if (who) {
      const t = smooth(seg(p, 0.62, 0.7));
      who.style.setProperty('--o', t.toFixed(3));
      who.style.setProperty('--y', ((1 - t) * 60).toFixed(2));
    }
    const n = Math.max(1, words.length);
    words.forEach((word, i) => {
      const appear = smooth(seg(p, 0.64 + i * 0.01, 0.72 + i * 0.01));
      const from = 0.68 + (i / n) * 0.24;
      const lit = seg(p, from, from + 0.06);
      word.style.setProperty('--o', (0.16 * appear + 0.84 * lit).toFixed(3));
      word.style.setProperty('--y', ((1 - appear) * 45).toFixed(2));
    });
    if (bar) bar.style.transform = `scaleX(${p.toFixed(4)})`;
  };

  const proxy = { p: 0 };
  gsap.to(proxy, {
    p: 1,
    ease: 'none',
    onUpdate: () => apply(proxy.p),
    scrollTrigger: {
      trigger: section,
      start: 'top top',
      end: () => `+=${Math.round(window.innerHeight * (isMobile ? 1.8 : 2.4))}`,
      pin,
      // Refresh first: triggers created earlier by other modules (the page scroll meter,
      // footer reveals) must measure the page with this pin's spacing in place.
      refreshPriority: 10,
      scrub: 0.6,
      anticipatePin: 1,
      invalidateOnRefresh: true,
      onRefresh: () => forge?.measure(),
    },
  });
  apply(0);

  // The particle stage is fetched after page load, once the section is near.
  if (!still || !('IntersectionObserver' in window)) return;
  const mount = () => {
    const near = new IntersectionObserver(([entry]) => {
      if (!entry.isIntersecting) return;
      near.disconnect();
      import('./forge.js')
        .then(({ mountForge }) => mountForge(section, { isMobile }))
        .then((stage) => {
          if (!stage) return;
          forge = stage;
          apply(progress);
        })
        .catch(() => {});
    }, { rootMargin: '100% 0px' });
    near.observe(section);
  };
  if (document.readyState === 'complete') mount();
  else window.addEventListener('load', mount, { once: true });
}

/* ------------------------------------------------------------------ case file */
function initFileCard(root) {
  const article = root.querySelector('[data-csd-article]');
  const arc = root.querySelector('[data-csd-progress]');
  if (article && arc) {
    ScrollTrigger.create({
      trigger: article,
      start: 'top 75%',
      end: 'bottom 70%',
      onUpdate: (self) => { arc.style.strokeDashoffset = (100 - self.progress * 100).toFixed(2); },
    });
  }

  // In-page links land the target just under the header. Lenis' own anchor handling stacks the
  // page-wide scroll-padding on top of its offset, which parks chapters far down the screen.
  root.querySelectorAll('a[href^="#csd-"]').forEach((link) => {
    link.addEventListener('click', (event) => {
      const target = document.getElementById(decodeURIComponent(link.hash.slice(1)));
      if (!target) return;
      event.preventDefault();
      event.stopPropagation();
      const y = Math.max(0, target.getBoundingClientRect().top + window.scrollY - 130);
      if (window.cordLenis) window.cordLenis.scrollTo(y);
      else window.scrollTo({ top: y, behavior: 'instant' });
      history.replaceState(null, '', link.hash);
      if (!target.hasAttribute('tabindex')) target.setAttribute('tabindex', '-1');
      target.focus({ preventScroll: true });
    });
  });

  const links = [...root.querySelectorAll('[data-csd-toc]')];
  if (!links.length) return;
  const strip = links[0].closest('ol');
  const card = links[0].closest('[data-csd-file]');
  const activate = (index) => {
    links.forEach((link, i) => {
      const on = i === index;
      link.classList.toggle('is-active', on);
      if (on) link.setAttribute('aria-current', 'true');
      else link.removeAttribute('aria-current');
    });
    // On narrow screens the chapter list is a horizontal strip: keep the active chip in view.
    const active = links[index];
    if (active && strip && strip.scrollWidth > strip.clientWidth + 4) {
      const li = active.parentElement;
      strip.scrollTo({ left: li.offsetLeft - (strip.clientWidth - li.offsetWidth) / 2, behavior: 'smooth' });
    } else if (active && card && card.scrollHeight > card.clientHeight + 4) {
      // On desktop the sticky card scrolls inside itself: keep the active chapter visible.
      const box = card.getBoundingClientRect();
      const row = active.getBoundingClientRect();
      if (row.top < box.top + 12 || row.bottom > box.bottom - 12) {
        card.scrollBy({ top: row.top - box.top - (box.height - row.height) / 2, behavior: 'smooth' });
      }
    }
  };
  // The active chapter is the last one whose top has crossed 55% of the viewport. Reading the
  // cached trigger starts (no layout reads) also covers fast jumps that skip a whole chapter.
  const marks = [...root.querySelectorAll('[data-csd-chapter]')].map((chapter) => ({
    index: Number(chapter.dataset.csdChapter),
    st: ScrollTrigger.create({ trigger: chapter, start: 'top 55%' }),
  }));
  let current = null;
  const spy = (y) => {
    let index = -1;
    marks.forEach((mark) => { if (y >= mark.st.start) index = mark.index; });
    if (index !== current) {
      current = index;
      activate(index);
    }
  };
  ScrollTrigger.create({
    trigger: root.querySelector('[data-csd-article]') || root,
    start: 'top bottom',
    end: 'bottom top',
    onUpdate: (self) => spy(self.scroll()),
    onRefresh: (self) => spy(self.scroll()),
  });
}

/* ------------------------------------------------------------------ filmstrip */
function initStrip(strip, { reduced, rtl }) {
  const track = strip.querySelector('[data-csd-track]');
  const prev = strip.querySelector('[data-csd-prev]');
  const next = strip.querySelector('[data-csd-next]');
  if (!track) return;
  const step = () => {
    const slide = track.firstElementChild;
    return slide ? slide.getBoundingClientRect().width + 18 : track.clientWidth * 0.8;
  };
  const go = (dir) => track.scrollBy({ left: dir * (rtl ? -1 : 1) * step(), behavior: reduced ? 'auto' : 'smooth' });
  prev?.addEventListener('click', () => go(-1));
  next?.addEventListener('click', () => go(1));

  let pending = false;
  const sync = () => {
    pending = false;
    const max = track.scrollWidth - track.clientWidth;
    const pos = Math.abs(track.scrollLeft);
    if (prev) prev.disabled = pos < 4;
    if (next) next.disabled = pos > max - 4;
  };
  track.addEventListener('scroll', () => {
    if (pending) return;
    pending = true;
    requestAnimationFrame(sync);
  }, { passive: true });
  sync();

  // Mouse drag scrolling; a drag never opens the lightbox.
  let startX = 0;
  let startLeft = 0;
  let dragging = false;
  let moved = false;
  track.addEventListener('pointerdown', (event) => {
    if (event.pointerType !== 'mouse' || event.button !== 0) return;
    dragging = true;
    moved = false;
    startX = event.clientX;
    startLeft = track.scrollLeft;
  });
  window.addEventListener('pointermove', (event) => {
    if (!dragging) return;
    const dx = event.clientX - startX;
    if (!moved && Math.abs(dx) > 6) {
      moved = true;
      track.classList.add('is-dragging');
    }
    if (moved) track.scrollLeft = startLeft - dx;
  }, { passive: true });
  window.addEventListener('pointerup', () => {
    if (!dragging) return;
    dragging = false;
    if (moved) requestAnimationFrame(() => track.classList.remove('is-dragging'));
  });
  track.addEventListener('click', (event) => {
    if (moved) {
      event.preventDefault();
      event.stopPropagation();
      moved = false;
    }
  }, true);
}

/* ------------------------------------------------------------------ video */
function initVideos(root) {
  root.addEventListener('click', (event) => {
    const button = event.target.closest('.csd-video__play');
    if (!button) return;
    const box = button.closest('.csd-video');
    const yt = box?.dataset.csdYt;
    const tiktok = box?.dataset.csdTiktok;
    if (!yt && !tiktok) return;
    const frame = document.createElement('iframe');
    frame.src = yt
      ? `https://www.youtube-nocookie.com/embed/${encodeURIComponent(yt)}?autoplay=1&rel=0&playsinline=1`
      : `https://www.tiktok.com/embed/v2/${encodeURIComponent(tiktok)}`;
    frame.title = button.getAttribute('aria-label') || 'Video';
    frame.allow = 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share';
    frame.allowFullscreen = true;
    frame.referrerPolicy = 'strict-origin-when-cross-origin';
    box.classList.add('is-playing');
    button.replaceWith(frame);
    frame.focus();
  });
}

/* ------------------------------------------------------------------ lightbox */
function initLightbox(root, { rtl }) {
  const dialog = root.querySelector('[data-csd-lightbox]');
  const triggers = [...root.querySelectorAll('[data-csd-zoom]')];
  if (!dialog || !triggers.length || typeof dialog.showModal !== 'function') return;
  const img = dialog.querySelector('[data-csd-lb-img]');
  const caption = dialog.querySelector('[data-csd-lb-caption]');
  const count = dialog.querySelector('[data-csd-lb-count]');
  let index = 0;

  const show = (i) => {
    index = (i + triggers.length) % triggers.length;
    const source = triggers[index].querySelector('img');
    img.src = source.currentSrc || source.src;
    img.alt = source.alt;
    caption.textContent = source.alt;
    count.textContent = `${pad2(index + 1)} / ${pad2(triggers.length)}`;
  };
  const open = (i) => {
    dialog.classList.toggle('is-single', triggers.length < 2);
    show(i);
    dialog.showModal();
    window.cordLenis?.stop();
  };
  dialog.addEventListener('close', () => {
    window.cordLenis?.start();
    img.removeAttribute('src');
  });

  triggers.forEach((trigger, i) => trigger.addEventListener('click', () => open(i)));
  dialog.querySelector('[data-csd-lb-close]').addEventListener('click', () => dialog.close());
  dialog.querySelector('[data-csd-lb-prev]').addEventListener('click', () => show(index - 1));
  dialog.querySelector('[data-csd-lb-next]').addEventListener('click', () => show(index + 1));
  dialog.addEventListener('click', (event) => {
    if (event.target === dialog || event.target.classList.contains('csd-lightbox__stage')) dialog.close();
  });
  dialog.addEventListener('keydown', (event) => {
    if (event.key !== 'ArrowLeft' && event.key !== 'ArrowRight') return;
    event.preventDefault();
    const forward = event.key === (rtl ? 'ArrowLeft' : 'ArrowRight');
    show(index + (forward ? 1 : -1));
  });

  // Touch swipe between images.
  let sx = null;
  dialog.addEventListener('pointerdown', (event) => { if (event.pointerType !== 'mouse') sx = event.clientX; });
  dialog.addEventListener('pointerup', (event) => {
    if (sx === null) return;
    const dx = event.clientX - sx;
    sx = null;
    if (Math.abs(dx) < 50 || triggers.length < 2) return;
    const forward = rtl ? dx > 0 : dx < 0;
    show(index + (forward ? 1 : -1));
  });
}
