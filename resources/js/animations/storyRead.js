import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import SplitType from 'split-type';

gsap.registerPlugin(ScrollTrigger);

// Long-form reading pages.
//  - News / Marketing insights ([data-sr], partials/story-read): kinetic hero,
//    uncropped cover stage, local reading progress + contents, rich-text
//    upgrades (lead, pull quotes, lightbox, players, tables), related bento and
//    an "up next" teaser.
//  - Case studies (.cs-content): the original masked title / cover / blocks.
export function initStoryRead({ reduced, rtl }) {
  const root = document.querySelector('[data-sr]');
  if (root) {
    initArticle(root, { reduced, rtl });
    return;
  }
  initCaseStudyRead({ reduced, rtl });
}

/* ====================================================================== */
/* News / insights article                                                 */
/* ====================================================================== */

const ARABIC = /[\u0600-\u06FF\u0750-\u077F\u08A0-\u08FF\uFB50-\uFDFF\uFE70-\uFEFF]/;
const LATIN = /[A-Za-z0-9]/;
const YOUTUBE = /(?:youtube(?:-nocookie)?\.com\/(?:watch\?(?:[^#]*&)?v=|live\/|embed\/|shorts\/)|youtu\.be\/)([\w-]{11})/i;
const DESKTOP = '(min-width: 1080px)';

function copyText(rtl) {
  return rtl ? {
    play: 'تشغيل الفيديو', open: 'شاهد على يوتيوب', video: 'فيديو يوتيوب', table: 'جدول',
    viewer: 'عارض الصور', pan: 'اسحب لاستكشاف الصورة كاملة ↔', prev: 'الصورة السابقة', next: 'الصورة التالية', close: 'إغلاق', view: 'عرض الصورة',
    done: 'اكتملت القراءة',
    left: (n) => (n === 1 ? 'بقيت دقيقة' : n === 2 ? 'بقيت دقيقتان' : n <= 10 ? `بقيت ${n} دقائق` : `بقيت ${n} دقيقة`),
  } : {
    play: 'Play video', open: 'Watch on YouTube', video: 'YouTube video', table: 'Table',
    viewer: 'Image viewer', pan: 'Swipe to explore the full image ↔', prev: 'Previous image', next: 'Next image', close: 'Close', view: 'View image',
    done: 'Finished reading',
    left: (n) => `${n} min left`,
  };
}

/** Run `fn` once the first-visit preloader has lifted (or on the next frames). */
function whenReady(fn) {
  const loader = document.getElementById('cordLoader');
  if (!loader || loader.classList.contains('is-done')) {
    requestAnimationFrame(() => requestAnimationFrame(fn));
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

let REDUCED = false;

/** Scroll so `target` rests `-offset` px below the top of the viewport.
 *  A numeric target on purpose: given an element, Lenis also subtracts its
 *  scroll-margin-top and the page's scroll-padding-top, which pushed
 *  headings ~190px further down than intended. */
function scrollToTarget(target, offset = -100) {
  let top = target.getBoundingClientRect().top + window.scrollY + offset;
  // Ignore a pending reveal offset so the element lands where it will settle.
  const transform = getComputedStyle(target).transform;
  if (transform && transform !== 'none' && 'DOMMatrixReadOnly' in window) top -= new DOMMatrixReadOnly(transform).m42;
  top = Math.max(0, Math.round(top));
  if (window.cordLenis) window.cordLenis.scrollTo(top, { duration: 1.3, immediate: REDUCED });
  else window.scrollTo({ top, behavior: REDUCED ? 'auto' : 'smooth' });
}

function initArticle(root, { reduced, rtl }) {
  const t = copyText(rtl);
  REDUCED = !!reduced;
  const finePointer = window.matchMedia('(hover: hover) and (pointer: fine)').matches;
  const desktop = window.matchMedia(DESKTOP);
  const content = root.querySelector('[data-sr-content]');
  const hero = root.querySelector('[data-sr-hero]');
  const minutes = Number(root.dataset.srMinutes) || 1;

  if (content) tidyContent(content, t, rtl);
  const lightbox = createLightbox(t, { reduced, rtl, title: root.querySelector('[data-sr-title]')?.textContent.trim() || '' });
  bindZoom(root, content, lightbox, t);

  const items = content ? collectHeadings(content) : [];
  const dock = setupDock(root, items, desktop);
  const tocLists = [root.querySelector('[data-sr-toc-list]'), dock?.list].filter(Boolean);
  const tocNodes = tocLists.map((list) => renderToc(list, items, dock));
  if (items.length) root.querySelector('[data-sr-toc]')?.removeAttribute('hidden');
  trackReading(root, content, items, tocNodes, dock, minutes, t);
  setupShare(root, dock);
  dock?.refit(); // after the share / contents buttons have taken their room

  root.querySelector('[data-sr-start]')?.addEventListener('click', (event) => {
    const target = root.querySelector('[data-sr-body]');
    if (!target) return;
    // Keep Lenis's global hash-link handler from re-targeting this jump.
    event.preventDefault();
    event.stopPropagation();
    scrollToTarget(target, -40);
  });

  // Rich text height changes as lazy images decode: keep triggers in step.
  if (content && 'ResizeObserver' in window) {
    let timer = 0;
    let lastHeight = 0;
    new ResizeObserver(([entry]) => {
      const height = Math.round(entry.contentRect.height);
      if (!lastHeight || Math.abs(height - lastHeight) < 2) { lastHeight = height; return; }
      lastHeight = height;
      clearTimeout(timer);
      timer = setTimeout(() => ScrollTrigger.refresh(), 250);
    }).observe(content);
  }

  if (reduced) return;
  animateArticle(root, hero, content, { rtl, finePointer });
}

/* ---------------------------------------------------------- rich text */
function tidyContent(content, t, rtl) {
  // Spacer paragraphs pasted from editors ("<p><br></p>", "&nbsp;").
  content.querySelectorAll('p, div').forEach((block) => {
    if (block.textContent.trim() || block.querySelector('img, picture, iframe, video, audio, embed, object, svg, table, hr, canvas, input')) return;
    block.classList.add('sr-empty');
  });

  content.querySelectorAll('table').forEach((table) => {
    if (table.parentElement?.classList.contains('sr-table')) return;
    const wrap = document.createElement('div');
    wrap.className = 'sr-table';
    wrap.tabIndex = 0;
    wrap.setAttribute('role', 'region');
    wrap.setAttribute('aria-label', t.table);
    table.before(wrap);
    wrap.appendChild(table);
  });

  content.querySelectorAll('iframe, embed, object').forEach((frame) => {
    if (frame.closest('.sr-embed, .sr-video')) return;
    const w = frame.getAttribute('width');
    const h = frame.getAttribute('height');
    const wrap = document.createElement('div');
    wrap.className = 'sr-embed';
    if (/^\d+$/.test(w || '') && /^\d+$/.test(h || '') && +w > 0 && +h > 0) wrap.style.setProperty('--sr-embed', `${w} / ${h}`);
    const host = frame.parentElement;
    const lone = host && host !== content && host.tagName === 'P' && !host.textContent.trim() && host.children.length === 1;
    (lone ? host : frame).before(wrap);
    wrap.appendChild(frame);
    if (lone) host.remove();
  });

  // A paragraph that is nothing but a YouTube link becomes a click-to-play player.
  content.querySelectorAll('a[href]').forEach((link) => {
    const match = link.href.match(YOUTUBE);
    if (!match) return;
    const block = link.closest('p, div, li');
    if (!block || block === content || block.dataset.srVideo || !block.isConnected) return;
    const links = [...block.querySelectorAll('a[href]')];
    const same = links.every((a) => (a.href.match(YOUTUBE) || [])[1] === match[1]);
    const text = block.textContent.replace(/\s+/g, '');
    const linkText = links.map((a) => a.textContent.replace(/\s+/g, '')).join('');
    if (!same || text !== linkText || block.querySelector('img, iframe')) return;
    block.dataset.srVideo = '1';
    block.replaceWith(buildVideo(match[1], link.href, t));
  });

  // The opening paragraph becomes the standfirst (drop cap on Latin pages).
  const lead = [...content.querySelectorAll('p')].find((p) => !p.classList.contains('sr-empty')
    && !p.closest('li, blockquote, table, figure, .sr-video')
    && !p.querySelector('img, iframe')
    && p.textContent.trim().length >= 60);
  if (lead) lead.classList.add('sr-lead');
}

function buildVideo(id, href, t) {
  const figure = document.createElement('figure');
  figure.className = 'sr-video';
  const frame = document.createElement('div');
  frame.className = 'sr-video__frame';
  const play = document.createElement('button');
  play.type = 'button';
  play.className = 'sr-video__play';
  play.setAttribute('aria-label', t.play);
  const thumb = document.createElement('img');
  thumb.className = 'sr-video__thumb';
  thumb.alt = '';
  thumb.loading = 'lazy';
  thumb.decoding = 'async';
  thumb.width = 480;
  thumb.height = 360;
  thumb.addEventListener('error', () => thumb.remove(), { once: true });
  thumb.src = `https://i.ytimg.com/vi/${id}/hqdefault.jpg`;
  const icon = document.createElement('span');
  icon.className = 'sr-video__icon';
  icon.setAttribute('aria-hidden', 'true');
  const badge = document.createElement('span');
  badge.className = 'sr-video__badge';
  badge.setAttribute('aria-hidden', 'true');
  badge.textContent = 'YouTube';
  play.append(thumb, icon, badge);
  frame.appendChild(play);

  const caption = document.createElement('figcaption');
  const out = document.createElement('a');
  out.className = 'sr-video__link';
  out.href = href;
  out.target = '_blank';
  out.rel = 'noopener nofollow';
  out.textContent = `${t.open} `;
  const arrow = document.createElement('span');
  arrow.setAttribute('aria-hidden', 'true');
  arrow.textContent = '↗';
  out.appendChild(arrow);
  caption.appendChild(out);
  figure.append(frame, caption);

  play.addEventListener('click', () => {
    const iframe = document.createElement('iframe');
    iframe.src = `https://www.youtube-nocookie.com/embed/${id}?autoplay=1&rel=0&modestbranding=1`;
    iframe.title = t.video;
    iframe.allow = 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; fullscreen';
    iframe.allowFullscreen = true;
    play.replaceWith(iframe);
    iframe.focus();
  });
  return figure;
}

/* ---------------------------------------------------------- images + lightbox */
function bindZoom(root, content, lightbox, t) {
  const coverButton = root.querySelector('[data-sr-zoom]');
  if (coverButton) {
    coverButton.dataset.srZoomable = '';
    coverButton.addEventListener('click', () => lightbox.open(coverButton));
  }
  if (!content) return;
  const classify = (img) => {
    if (img.dataset.srZoomable !== undefined || img.naturalWidth < 160) return;
    img.classList.add('sr-img');
    const host = img.parentElement;
    const alone = host === content || (host && !host.textContent.trim() && host.querySelectorAll('img').length === 1 && !host.closest('li, table, figure'));
    if (alone && img.naturalWidth >= 900) img.classList.add('sr-wide');
    img.dataset.srZoomable = '';
    img.tabIndex = 0;
    img.setAttribute('role', 'button');
    if (!img.getAttribute('aria-label')) img.setAttribute('aria-label', img.alt ? `${t.view}: ${img.alt}` : t.view);
  };
  content.querySelectorAll('img').forEach((img) => {
    if (img.closest('a, .sr-video')) return;
    if (img.complete && img.naturalWidth) classify(img);
    else img.addEventListener('load', () => classify(img), { once: true });
  });
  content.addEventListener('click', (event) => {
    const img = event.target.closest?.('img[data-sr-zoomable]');
    if (img) lightbox.open(img);
  });
  content.addEventListener('keydown', (event) => {
    if (event.key !== 'Enter' && event.key !== ' ') return;
    const img = event.target.closest?.('img[data-sr-zoomable]');
    if (!img) return;
    event.preventDefault();
    lightbox.open(img);
  });
}

function createLightbox(t, { reduced, rtl, title }) {
  let dialog = null;
  let image;
  let caption;
  let counter;
  let prevBtn;
  let nextBtn;
  let list = [];
  let index = 0;
  let opener = null;
  const html = document.documentElement;
  const imgOf = (el) => (el.tagName === 'IMG' ? el : el.querySelector('img'));
  const collect = () => [...document.querySelectorAll('[data-sr-zoomable]')].map(imgOf).filter(Boolean);

  const show = (i, dir) => {
    index = (i + list.length) % list.length;
    const source = list[index];
    image.src = source.currentSrc || source.src;
    image.alt = source.alt || '';
    caption.textContent = source.alt && source.alt.trim() !== title ? source.alt : '';
    // Very wide images on a narrow screen: full readable height, pan sideways.
    const ratio = source.naturalWidth / (source.naturalHeight || 1);
    const pan = window.innerWidth < 760 && ratio > 1.7 && source.naturalHeight > 0;
    dialog.classList.toggle('is-pan', pan);
    image.style.setProperty('--nh', `${source.naturalHeight || 0}px`);
    if (pan) dialog.querySelector('.sr-lightbox__stage').scrollLeft = 0;
    counter.textContent = `${index + 1} / ${list.length}`;
    const single = list.length < 2;
    prevBtn.hidden = single;
    nextBtn.hidden = single;
    counter.hidden = single;
    if (!reduced && dir) gsap.fromTo(image, { opacity: 0, x: dir * (rtl ? -48 : 48) }, { opacity: 1, x: 0, duration: 0.55, ease: 'power3.out' });
  };
  // Lazy images keep arriving while the viewer is open: re-read the set on every step.
  const step = (dir) => {
    const current = list[index];
    list = collect();
    const at = list.indexOf(current);
    if (list.length > 1) show((at < 0 ? index : at) + dir, dir);
  };

  const build = () => {
    dialog = document.createElement('dialog');
    dialog.className = 'sr-lightbox';
    dialog.setAttribute('aria-label', t.viewer);
    dialog.innerHTML = `
      <div class="sr-lightbox__stage"><img class="sr-lightbox__img" alt=""></div>
      <div class="sr-lightbox__foot">
        <p class="sr-lightbox__hint"></p>
        <p class="sr-lightbox__cap"></p>
        <div class="sr-lightbox__nav">
          <button type="button" class="sr-lightbox__btn" data-sr-lb-prev><span aria-hidden="true">←</span></button>
          <span class="sr-lightbox__count" aria-live="polite"></span>
          <button type="button" class="sr-lightbox__btn" data-sr-lb-next><span aria-hidden="true">→</span></button>
        </div>
      </div>
      <button type="button" class="sr-lightbox__btn sr-lightbox__close" data-sr-lb-close><span aria-hidden="true">✕</span></button>`;
    image = dialog.querySelector('.sr-lightbox__img');
    caption = dialog.querySelector('.sr-lightbox__cap');
    counter = dialog.querySelector('.sr-lightbox__count');
    prevBtn = dialog.querySelector('[data-sr-lb-prev]');
    nextBtn = dialog.querySelector('[data-sr-lb-next]');
    dialog.querySelector('.sr-lightbox__hint').textContent = t.pan;
    prevBtn.setAttribute('aria-label', t.prev);
    nextBtn.setAttribute('aria-label', t.next);
    dialog.querySelector('[data-sr-lb-close]').setAttribute('aria-label', t.close);
    document.body.appendChild(dialog);

    prevBtn.addEventListener('click', () => step(-1));
    nextBtn.addEventListener('click', () => step(1));
    dialog.querySelector('[data-sr-lb-close]').addEventListener('click', () => dialog.close());
    dialog.addEventListener('click', (event) => {
      if (event.target === dialog || (event.target.classList.contains('sr-lightbox__stage') && !dialog.classList.contains('is-pan'))) dialog.close();
    });
    dialog.addEventListener('keydown', (event) => {
      if (event.key === 'ArrowRight') step(rtl ? -1 : 1);
      if (event.key === 'ArrowLeft') step(rtl ? 1 : -1);
    });
    let startX = null;
    dialog.addEventListener('pointerdown', (event) => { startX = event.isPrimary ? event.clientX : null; });
    dialog.addEventListener('pointerup', (event) => {
      if (startX === null || dialog.classList.contains('is-pan')) return;
      const dx = event.clientX - startX;
      startX = null;
      if (Math.abs(dx) > 50) step((dx < 0 ? 1 : -1) * (rtl ? -1 : 1));
    });
    dialog.addEventListener('close', () => {
      html.classList.remove('sr-locked');
      window.cordLenis?.start?.();
      opener?.focus?.({ preventScroll: true });
    });
  };

  return {
    open(el) {
      const source = imgOf(el);
      if (!source) return;
      if (!dialog) build();
      // Let the rest of the story's images load so the whole set can be browsed.
      document.querySelectorAll('[data-sr-content] img[loading="lazy"]').forEach((img) => { img.loading = 'eager'; });
      list = collect();
      opener = el;
      const from = source.getBoundingClientRect();
      html.classList.add('sr-locked');
      window.cordLenis?.stop?.();
      // Fill (and hide the unused arrows) before opening: showModal() focuses the
      // first visible control, and hiding it afterwards dropped focus to <body>.
      show(Math.max(0, list.indexOf(source)), 0);
      dialog.showModal();
      dialog.querySelector('[data-sr-lb-close]').focus({ preventScroll: true });
      if (dialog.classList.contains('is-pan')) dialog.querySelector('.sr-lightbox__stage').scrollLeft = 0;
      if (reduced) return;
      const flip = () => {
        const to = image.getBoundingClientRect();
        if (!to.width || !from.width) return;
        gsap.fromTo(image, {
          x: from.left + from.width / 2 - (to.left + to.width / 2),
          y: from.top + from.height / 2 - (to.top + to.height / 2),
          scale: from.width / to.width, opacity: 1,
        }, { x: 0, y: 0, scale: 1, duration: 0.75, ease: 'expo.out' });
      };
      if (image.complete && image.naturalWidth) flip();
      else image.addEventListener('load', flip, { once: true });
    },
  };
}

/* ---------------------------------------------------------- contents */
function collectHeadings(content) {
  let heads = [...content.querySelectorAll('h2, h3')]
    .filter((h) => !h.closest('blockquote, table, li, .sr-video') && h.textContent.replace(/\s+/g, ' ').trim().length > 1);
  if (heads.length > 24) heads = heads.filter((h) => h.tagName === 'H2');
  if (heads.length < 2 || heads.length > 24) return [];
  const hasH2 = heads.some((h) => h.tagName === 'H2');
  let n = 0;
  return heads.map((el, i) => {
    if (!el.id) el.id = `sr-sec-${i + 1}`;
    const sub = hasH2 && el.tagName === 'H3';
    if (!sub) n += 1;
    const num = sub ? '' : String(n).padStart(2, '0');
    // Chapter numeral drawn in the free margin column on desktop (CSS ::after).
    if (num) el.dataset.srN = num;
    return { el, sub, n: num, text: el.textContent.replace(/\s+/g, ' ').trim() };
  });
}

function renderToc(list, items, dock) {
  list.textContent = '';
  const nodes = items.map((item) => {
    const li = document.createElement('li');
    li.className = `sr-toc__item${item.sub ? ' sr-toc__item--sub' : ''}`;
    const a = document.createElement('a');
    a.href = `#${item.el.id}`;
    const num = document.createElement('span');
    num.className = 'sr-toc__n';
    num.setAttribute('aria-hidden', 'true');
    num.textContent = item.n;
    const text = document.createElement('span');
    text.className = 'sr-toc__t';
    text.textContent = item.text;
    a.append(num, text);
    a.addEventListener('click', (event) => {
      // Lenis (anchors option) would otherwise re-run this jump with the
      // heading's scroll-margin and the page's scroll-padding added on top.
      event.preventDefault();
      event.stopPropagation();
      dock?.close();
      scrollToTarget(item.el, -100);
      item.el.setAttribute('tabindex', '-1');
      item.el.focus({ preventScroll: true });
    });
    li.appendChild(a);
    list.appendChild(li);
    return li;
  });
  return { list, nodes };
}

/* ---------------------------------------------------------- progress + dock */
function setupDock(root, items, desktop) {
  const dock = root.querySelector('[data-sr-dock]');
  if (!dock) return null;
  document.body.appendChild(dock); // fixed positioning must not depend on page wrappers
  dock.hidden = false;
  const toggle = dock.querySelector('[data-sr-dock-toggle]');
  const panel = dock.querySelector('[data-sr-dock-panel]');
  const titleNode = dock.querySelector('[data-sr-dock-title]');
  const storyTitle = titleNode?.textContent.replace(/\s+/g, ' ').trim() || '';
  const header = document.querySelector('[data-cx-header]');
  const html = document.documentElement;
  let inBody = false;
  let railIn = false;
  let open = false;
  let titleText = storyTitle;

  const sync = () => {
    const show = !desktop.matches && inBody && (open || !header || header.classList.contains('is-hidden'));
    dock.classList.toggle('is-shown', show);
    dock.toggleAttribute('inert', !show);
    // One progress readout at a time: while the article's own gauge is on
    // screen (rail on desktop, this dock on phones) the sitewide meter steps aside.
    html.classList.toggle('sr-reading', desktop.matches ? railIn : show);
  };
  const refit = () => { if (titleNode) fitLine(titleNode, titleText); };
  let resizeTimer = 0;
  window.addEventListener('resize', () => { clearTimeout(resizeTimer); resizeTimer = setTimeout(refit, 200); }, { passive: true });
  document.fonts?.ready?.then(refit);
  const setOpen = (value) => {
    open = value && items.length > 0;
    panel.hidden = !open;
    dock.classList.toggle('is-open', open);
    toggle.setAttribute('aria-expanded', String(open));
    sync();
  };
  if (items.length) {
    toggle.hidden = false;
    toggle.addEventListener('click', () => setOpen(!open));
  }
  document.addEventListener('keydown', (event) => { if (event.key === 'Escape' && open) { setOpen(false); toggle.focus(); } });
  document.addEventListener('pointerdown', (event) => { if (open && !dock.contains(event.target)) setOpen(false); });
  if (header) new MutationObserver(sync).observe(header, { attributes: true, attributeFilter: ['class'] });
  desktop.addEventListener?.('change', () => { setOpen(false); sync(); refit(); });

  const body = root.querySelector('[data-sr-body]');
  if (body) {
    ScrollTrigger.create({
      trigger: body, start: 'top 35%', end: 'bottom 45%',
      onToggle: (self) => { inBody = self.isActive; if (!inBody) setOpen(false); else sync(); },
    });
    // Desktop: the rail's gauge is on screen for most of the body's run.
    ScrollTrigger.create({
      trigger: body, start: 'top 80%', end: 'bottom 25%',
      onToggle: (self) => { railIn = self.isActive; sync(); },
    });
  }
  sync();
  return {
    el: dock,
    list: dock.querySelector('[data-sr-dock-list]'),
    close: () => setOpen(false),
    refit,
    /** Show a section title in the bar (null: the story title). */
    setTitle: (text) => {
      titleText = text || storyTitle;
      refit();
    },
  };
}

/** Fit a one-line label by dropping whole words. CSS text-overflow on mixed
 *  Arabic/Latin text clips at the visual edge and can cut a Latin name from its
 *  start ("…nders Live Africa"); trimming words keeps every name whole. */
function fitLine(node, text) {
  node.textContent = text;
  const room = node.clientWidth;
  if (!room || node.scrollWidth <= room + 1) return;
  const words = text.split(' ');
  const cut = (n) => `${words.slice(0, n).join(' ').replace(/[\s:;,.،؛\-–—]+$/u, '')}…`;
  let lo = 1;
  let hi = words.length - 1;
  let best = 1;
  while (lo <= hi) {
    const mid = (lo + hi) >> 1;
    node.textContent = cut(mid);
    if (node.scrollWidth <= room + 1) { best = mid; lo = mid + 1; } else hi = mid - 1;
  }
  node.textContent = cut(best);
}

function trackReading(root, content, items, tocNodes, dock, minutes, t) {
  if (!content) return;
  const rings = [...root.querySelectorAll('[data-sr-ring]'), ...(dock ? dock.el.querySelectorAll('[data-sr-ring]') : [])];
  const pcts = [...root.querySelectorAll('[data-sr-pct]')];
  const lefts = [...root.querySelectorAll('[data-sr-left]'), ...(dock ? dock.el.querySelectorAll('[data-sr-left]') : [])];
  const initialLeft = lefts[0]?.textContent || '';
  let last = -1;
  let lastLeft = '';

  const setProgress = (progress) => {
    const pct = Math.round(progress * 100);
    if (pct === last) return;
    last = pct;
    const remaining = Math.ceil(minutes * (1 - progress) - 0.05);
    const label = pct <= 0 ? initialLeft : pct >= 99 ? t.done : t.left(Math.max(1, remaining));
    rings.forEach((ring) => { ring.style.strokeDashoffset = String(100 - pct); });
    pcts.forEach((node) => { node.textContent = String(pct); });
    if (label !== lastLeft) {
      lastLeft = label;
      lefts.forEach((node) => { node.textContent = label; });
    }
  };
  ScrollTrigger.create({
    trigger: content, start: 'top 70%', end: 'bottom 70%', invalidateOnRefresh: true,
    onUpdate: (self) => setProgress(self.progress),
    onRefresh: (self) => setProgress(self.progress),
  });
  setProgress(0);

  if (!items.length) return;
  let active = -2;
  const setActive = (i) => {
    if (i === active) return;
    active = i;
    tocNodes.forEach(({ list, nodes }) => {
      nodes.forEach((node, k) => {
        node.classList.toggle('is-active', k === i);
        node.classList.toggle('is-past', k < i);
        const link = node.firstElementChild;
        if (k === i) link.setAttribute('aria-current', 'location');
        else link.removeAttribute('aria-current');
      });
      // Keep the active entry visible inside a long, scrollable list.
      const current = nodes[i];
      if (current && list.scrollHeight > list.clientHeight + 4) {
        const top = current.offsetTop - list.clientHeight / 2 + current.offsetHeight / 2;
        list.scrollTo({ top, behavior: 'smooth' });
      }
    });
    items.forEach((item, k) => item.el.classList.toggle('is-current', k === i));
    dock?.setTitle(i >= 0 ? items[i].text : null);
  };
  items.forEach((item, i) => {
    ScrollTrigger.create({
      trigger: item.el, start: 'top 42%',
      onEnter: () => setActive(i),
      onLeaveBack: () => setActive(i - 1),
    });
  });
  setActive(-1);
}

/* ---------------------------------------------------------- share */
function setupShare(root, dock) {
  const toast = root.querySelector('[data-sr-toast]');
  if (toast) document.body.appendChild(toast);
  let toastTimer = 0;
  const notify = () => {
    if (!toast) return;
    toast.textContent = toast.dataset.copied || '';
    toast.classList.add('is-shown');
    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => {
      toast.classList.remove('is-shown');
      setTimeout(() => { toast.textContent = ''; }, 500);
    }, 2200);
  };
  const fallbackCopy = (text) => {
    const area = document.createElement('textarea');
    area.value = text;
    area.setAttribute('readonly', '');
    area.style.cssText = 'position:fixed;top:0;left:0;opacity:0;pointer-events:none';
    document.body.appendChild(area);
    area.select();
    let ok = false;
    try { ok = document.execCommand('copy'); } catch { ok = false; }
    area.remove();
    return ok;
  };
  root.querySelectorAll('[data-sr-copy]').forEach((button) => {
    button.addEventListener('click', async () => {
      const url = button.dataset.url || window.location.href;
      let ok = false;
      try {
        await navigator.clipboard.writeText(url);
        ok = true;
      } catch {
        ok = fallbackCopy(url);
      }
      if (!ok) return;
      const icon = button.querySelector('i');
      button.classList.add('is-done');
      icon?.classList.replace('fa-link', 'fa-check');
      notify();
      setTimeout(() => {
        button.classList.remove('is-done');
        icon?.classList.replace('fa-check', 'fa-link');
      }, 2200);
    });
  });

  const canShare = typeof navigator.share === 'function' && window.matchMedia('(pointer: coarse)').matches;
  const natives = [...root.querySelectorAll('[data-sr-native]'), ...(dock ? dock.el.querySelectorAll('[data-sr-native]') : [])];
  if (!canShare) return;
  const title = root.querySelector('[data-sr-title]')?.textContent.replace(/\s+/g, ' ').trim() || document.title;
  natives.forEach((button) => {
    button.hidden = false;
    button.addEventListener('click', () => {
      navigator.share({ title, url: root.querySelector('[data-sr-copy]')?.dataset.url || window.location.href }).catch(() => {});
    });
  });
}

/* ---------------------------------------------------------- motion */
/** Split a heading into masked word units. Latin runs inside Arabic are kept
 *  together in one LTR island so brand names never reorder. */
function splitWords(el, rtl) {
  if (!el || el.dataset.srSplit) return;
  const tokens = el.textContent.replace(/\s+/g, ' ').trim().split(' ').filter(Boolean);
  if (!tokens.length) return;
  const frag = document.createDocumentFragment();
  let group = null;
  tokens.forEach((token, i) => {
    const unit = document.createElement('span');
    unit.className = 'sr-w';
    const inner = document.createElement('span');
    inner.className = 'sr-w__i';
    inner.style.setProperty('--i', String(i));
    inner.textContent = token;
    unit.appendChild(inner);
    const latin = rtl && LATIN.test(token) && !ARABIC.test(token);
    if (latin) {
      if (group) {
        group.appendChild(document.createTextNode(' '));
      } else {
        if (i) frag.appendChild(document.createTextNode(' '));
        group = document.createElement('span');
        group.className = 'sr-ltr';
        group.dir = 'ltr';
        frag.appendChild(group);
      }
      group.appendChild(unit);
    } else {
      group = null;
      if (i) frag.appendChild(document.createTextNode(' '));
      frag.appendChild(unit);
    }
  });
  el.textContent = '';
  el.appendChild(frag);
  el.dataset.srSplit = '1';
}

/** Wrap every word of a block (keeping inline markup) for the scroll-lit read. */
function wrapWords(el) {
  const walker = document.createTreeWalker(el, NodeFilter.SHOW_TEXT);
  const nodes = [];
  while (walker.nextNode()) if (walker.currentNode.nodeValue.trim()) nodes.push(walker.currentNode);
  nodes.forEach((node) => {
    const frag = document.createDocumentFragment();
    node.nodeValue.split(/(\s+)/).forEach((part) => {
      if (!part) return;
      if (/^\s+$/.test(part)) {
        frag.appendChild(document.createTextNode(part));
        return;
      }
      const span = document.createElement('span');
      span.className = 'sr-lw';
      span.textContent = part;
      frag.appendChild(span);
    });
    node.replaceWith(frag);
  });
  return [...el.querySelectorAll('.sr-lw')];
}

function lightUp(el) {
  const words = wrapWords(el);
  if (words.length < 6) return;
  // Lit while the block rises through the lower part of the screen, so it is
  // fully readable by the time it sits where people actually read.
  gsap.fromTo(words, { opacity: 0.24 }, {
    opacity: 1, ease: 'none', stagger: 0.08,
    scrollTrigger: { trigger: el, start: 'top 94%', end: 'bottom 80%', scrub: 0.5 },
  });
}

/** Play the reveal, then hand the element back to its own styles (hover etc.). */
function settle(el, delay = 0) {
  el.classList.add('is-in');
  setTimeout(() => el.classList.remove('sr-rv', 'sr-rv--media', 'is-in'), 1300 + delay);
}

/** Reveal each element as it enters; elements already on screen stay put. */
function revealOnEnter(elements, media = false) {
  const vh = window.innerHeight;
  const below = elements.filter((el) => el.getBoundingClientRect().top > vh * 0.9);
  if (!below.length || !('IntersectionObserver' in window)) return;
  const io = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
      if (!entry.isIntersecting) return;
      settle(entry.target);
      io.unobserve(entry.target);
    });
  }, { rootMargin: '0px 0px -10% 0px' });
  below.forEach((el) => {
    el.classList.add('sr-rv');
    if (media) el.classList.add('sr-rv--media');
    io.observe(el);
  });
}

function onceInView(el, callback, margin = '0px 0px -15% 0px') {
  const io = new IntersectionObserver(([entry]) => {
    if (!entry.isIntersecting) return;
    io.disconnect();
    callback();
  }, { rootMargin: margin });
  io.observe(el);
}

function animateArticle(root, hero, content, { rtl, finePointer }) {
  const mm = gsap.matchMedia();

  // Hero: words rise out of their masks after the loader, the cover irises open.
  if (hero) {
    splitWords(hero.querySelector('[data-sr-title]'), rtl);
    hero.classList.add('is-armed');
    root.classList.add('is-armed');
    whenReady(() => {
      void hero.offsetWidth;
      hero.classList.add('is-in');
      root.classList.add('is-in');
      setTimeout(() => root.classList.add('is-settled'), 2400);
    });

    const inner = hero.querySelector('[data-sr-hero-inner]');
    if (inner) {
      gsap.fromTo(inner, { y: 0, opacity: 1 }, {
        y: () => -hero.offsetHeight * 0.16, opacity: 0.25, ease: 'none',
        scrollTrigger: { trigger: hero, start: 'top top', end: 'bottom top', scrub: true, invalidateOnRefresh: true },
      });
    }
    if ('IntersectionObserver' in window) {
      new IntersectionObserver(([entry]) => hero.classList.toggle('is-off', !entry.isIntersecting)).observe(hero);
    }
    const glow = hero.querySelector('[data-sr-glow]');
    if (glow && finePointer) {
      let box = null;
      let frame = 0;
      let px = 0;
      let py = 0;
      hero.addEventListener('pointerenter', () => { box = hero.getBoundingClientRect(); });
      hero.addEventListener('pointermove', (event) => {
        px = event.clientX;
        py = event.clientY;
        if (frame) return;
        frame = requestAnimationFrame(() => {
          frame = 0;
          if (!box) box = hero.getBoundingClientRect();
          glow.style.setProperty('--gx', `${((px - box.left) / box.width - (rtl ? 0.25 : 0.75)) * 380}px`);
          glow.style.setProperty('--gy', `${((py - box.top) / box.height - 0.3) * 260}px`);
        });
      }, { passive: true });
      hero.addEventListener('pointerleave', () => {
        box = null;
        glow.style.setProperty('--gx', '0px');
        glow.style.setProperty('--gy', '0px');
      });
      window.addEventListener('scroll', () => { box = null; }, { passive: true });
    }
  }

  // Outlined ghost type drifts against the scroll (mirrored in Arabic).
  root.querySelectorAll('[data-sr-ghost]').forEach((track) => {
    const host = track.closest('.sr-hero, .sr-next') || track;
    gsap.fromTo(track, { xPercent: rtl ? -4 : 4 }, {
      xPercent: rtl ? 22 : -22, ease: 'none',
      scrollTrigger: { trigger: host, start: 'top bottom', end: 'bottom top', scrub: 0.6 },
    });
  });

  // Cover as a stacked scene: CSS pins it (sticky) and the story sheet slides
  // up over it; here the whole image recedes and dims while it is covered, so
  // it is never cropped, only put "behind" the text.
  const cover = root.querySelector('[data-sr-cover]');
  const body = root.querySelector('[data-sr-body]');
  if (cover && body) {
    mm.add('(min-height: 600px)', () => {
      const stage = cover.querySelector('.sr-cover__stage');
      const img = cover.querySelector('.sr-cover__img');
      const pinTop = () => parseFloat(getComputedStyle(cover).top) || 0;
      const tl = gsap.timeline({
        defaults: { ease: 'none' },
        scrollTrigger: {
          trigger: body, scrub: true, invalidateOnRefresh: true,
          start: () => `top ${Math.round(pinTop() + cover.offsetHeight)}px`,
          end: () => `top ${Math.round(pinTop())}px`,
        },
      });
      tl.fromTo(stage, { scale: 1, yPercent: 0 }, { scale: 0.86, yPercent: -4, duration: 1 }, 0);
      if (img) tl.fromTo(img, { filter: 'brightness(1) saturate(1)' }, { filter: 'brightness(0.4) saturate(0.7)', duration: 1 }, 0);
      // The cover's light (its blurred copy spilling into the hero) goes out
      // before it could show on the paper above the pinned frame. A custom
      // property, not inline opacity, so the global reveal safety net leaves it.
      tl.fromTo(cover, { '--sr-aura': 1 }, { '--sr-aura': 0, duration: 0.55 }, 0);
    });
  }

  if (content) {
    const lead = content.querySelector('.sr-lead');
    if (lead && lead.textContent.trim().split(/\s+/).length <= 140) lightUp(lead);
    content.querySelectorAll('blockquote').forEach((quote) => lightUp(quote));
    revealOnEnter([...content.querySelectorAll('h2, h3, .sr-table, figure:not(.sr-video)')].filter((el) => !el.closest('li, blockquote')));
    revealOnEnter([...content.querySelectorAll('.sr-video, .sr-embed, img')].filter((el) => !el.closest('.sr-video, figure') || el.classList.contains('sr-video')), true);
  }
  const about = root.querySelector('.sr-about');
  if (about) revealOnEnter([about]);

  // Related bento: cards rise together when the grid arrives.
  const grid = root.querySelector('[data-sr-cards]');
  if (grid) {
    const cards = [...grid.children];
    if (grid.getBoundingClientRect().top > window.innerHeight * 0.9) {
      cards.forEach((card, i) => { card.classList.add('sr-rv'); card.style.setProperty('--i', String(i)); });
      onceInView(grid, () => cards.forEach((card, i) => settle(card, i * 90)));
    }
    if (finePointer) {
      cards.forEach((card) => {
        let frame = 0;
        card.addEventListener('pointermove', (event) => {
          const { clientX, clientY } = event;
          if (frame) return;
          frame = requestAnimationFrame(() => {
            frame = 0;
            const box = card.getBoundingClientRect();
            card.style.setProperty('--px', `${clientX - box.left}px`);
            card.style.setProperty('--py', `${clientY - box.top}px`);
          });
        }, { passive: true });
      });
    }
  }

  // Up next: masked title + iris on arrival, a "Read" disc follows the cursor.
  const next = root.querySelector('[data-sr-next]');
  if (next) {
    splitWords(next.querySelector('[data-sr-next-title]'), rtl);
    if (next.getBoundingClientRect().top > window.innerHeight * 0.9) {
      next.classList.add('is-armed');
      onceInView(next, () => next.classList.add('is-in'), '0px 0px -25% 0px');
    }
    const link = next.querySelector('.sr-next__link');
    const cursor = next.querySelector('[data-sr-cursor]');
    if (finePointer && link && cursor) {
      const xTo = gsap.quickTo(cursor, 'x', { duration: 0.5, ease: 'power3' });
      const yTo = gsap.quickTo(cursor, 'y', { duration: 0.5, ease: 'power3' });
      let box = null;
      const local = (event) => {
        if (!box) box = link.getBoundingClientRect();
        return [event.clientX - box.left, event.clientY - box.top];
      };
      link.addEventListener('pointerenter', (event) => {
        box = null;
        const [x, y] = local(event);
        gsap.set(cursor, { x, y });
        link.classList.add('is-hover');
      });
      link.addEventListener('pointermove', (event) => {
        const [x, y] = local(event);
        xTo(x);
        yTo(y);
      }, { passive: true });
      link.addEventListener('pointerleave', () => { link.classList.remove('is-hover'); box = null; });
      window.addEventListener('scroll', () => { box = null; }, { passive: true });
    }
  }
}

/* ====================================================================== */
/* Case study detail (unchanged behaviour)                                 */
/* ====================================================================== */
const CASE_STUDY = {
  root: '.cs-content',
  hero: '.cs-hero',
  title: '.cs-hero h1',
  heroBits: '.cs-client-badge, .studio-case-hero__copy > p, .cs-service-tag',
  cover: '.studio-case-hero__image',
  body: '.cs-content',
  blocks: '.cs-article-content h2, .cs-article-content h3, .cs-article-content img, .cs-article-content iframe, .multi-slider-box, .company-boilerplate',
  rail: '.cs-sidebar-item',
};

function maskTitle(title, rtl, tl) {
  if (!title || typeof SplitType !== 'function' || title.dataset.revealDone) return;
  // Arabic must stay joined: split by words/lines only, never chars.
  const split = new SplitType(title, { types: 'lines, words', lineClass: 'reveal-line' });
  split.lines.forEach((line) => {
    const inner = document.createElement('span');
    inner.className = 'reveal-line-inner';
    while (line.firstChild) inner.appendChild(line.firstChild);
    line.appendChild(inner);
  });
  title.dataset.revealDone = '1';
  tl.fromTo(title.querySelectorAll('.reveal-line-inner'),
    { yPercent: 118, rotate: rtl ? -4 : 4 },
    { yPercent: 0, rotate: 0, duration: 1.15, stagger: 0.09 }, 0.15);
}

function progressBar(body) {
  const bar = document.createElement('div');
  bar.className = 'studio-progress';
  bar.setAttribute('aria-hidden', 'true');
  document.body.appendChild(bar);
  ScrollTrigger.create({
    trigger: body,
    start: 'top 80%',
    end: 'bottom bottom',
    onUpdate: (self) => gsap.set(bar, { scaleX: self.progress }),
  });
}

function initCaseStudyRead({ reduced, rtl }) {
  const layout = CASE_STUDY;
  if (!document.querySelector(layout.root)) return;
  const scope = document.querySelector(layout.hero || layout.root)?.parentElement || document;
  const body = document.querySelector(layout.body);
  if (body) progressBar(body);
  if (reduced) return;

  const intro = gsap.timeline({ defaults: { ease: 'power4.out' } });
  maskTitle(scope.querySelector(layout.title), rtl, intro);

  const bits = scope.querySelectorAll(layout.heroBits);
  if (bits.length) intro.from(bits, { autoAlpha: 0, y: 24, duration: 0.8, stagger: 0.06, clearProps: 'all' }, 0.05);

  const cover = scope.querySelector(layout.cover);
  if (cover) {
    intro.fromTo(cover,
      { clipPath: 'inset(14% 10% 14% 10% round 32px)', scale: 0.94 },
      { clipPath: 'inset(0% 0% 0% 0% round 32px)', scale: 1, duration: 1.4, ease: 'expo.out', clearProps: 'clipPath,transform' }, 0.35);
    const img = cover.querySelector('img');
    if (img) {
      gsap.fromTo(img, { yPercent: -7 }, {
        yPercent: 7, ease: 'none',
        scrollTrigger: { trigger: cover, start: 'top bottom', end: 'bottom top', scrub: true },
      });
    }
  }

  scope.querySelectorAll(layout.blocks).forEach((el) => {
    const media = el.tagName === 'IMG' || el.tagName === 'IFRAME';
    gsap.fromTo(el,
      media ? { clipPath: 'inset(10% 6% 10% 6% round 22px)', autoAlpha: 0, scale: 0.96 } : { autoAlpha: 0, x: rtl ? 40 : -40 },
      {
        autoAlpha: 1, x: 0, scale: 1, clipPath: 'inset(0% 0% 0% 0% round 22px)',
        duration: media ? 1.2 : 0.9, ease: 'power3.out', clearProps: 'clipPath,transform',
        scrollTrigger: { trigger: el, start: 'top 88%', once: true },
      });
  });

  const rail = scope.querySelectorAll(layout.rail);
  if (rail.length) {
    gsap.from(rail, {
      autoAlpha: 0, y: 18, scale: 0.9, duration: 0.6, stagger: 0.07, ease: 'back.out(2)', clearProps: 'all',
      scrollTrigger: { trigger: rail[0], start: 'top 85%', once: true },
    });
  }
}
