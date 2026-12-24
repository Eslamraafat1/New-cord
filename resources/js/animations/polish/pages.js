// Secondary pages: the 404 stage, the clients wall, the privacy contents, the team index and the packages dock.
import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import { pauseOffscreen } from './shared';

gsap.registerPlugin(ScrollTrigger);

// 404: the digits drift against the pointer (one CSS-variable write per frame).
function lost(root, { reduced, finePointer }) {
  pauseOffscreen([root]);
  const back = root.querySelector('[data-lost-back]');
  if (back && window.history.length > 1 && document.referrer && new URL(document.referrer).origin === window.location.origin) {
    back.hidden = false;
    back.addEventListener('click', () => window.history.back());
  }
  if (reduced || !finePointer) return;
  let frame = 0;
  let nx = 0;
  let ny = 0;
  root.addEventListener('pointermove', (event) => {
    nx = (event.clientX / window.innerWidth) * 2 - 1;
    ny = (event.clientY / window.innerHeight) * 2 - 1;
    if (frame) return;
    frame = requestAnimationFrame(() => {
      frame = 0;
      root.style.setProperty('--px', nx.toFixed(3));
      root.style.setProperty('--py', ny.toFixed(3));
    });
  }, { passive: true });
  root.addEventListener('pointerleave', () => {
    root.style.setProperty('--px', '0');
    root.style.setProperty('--py', '0');
  });
}

// Clients: the logo rows lean into fast scrolling, then settle.
function clients(root, { reduced, rtl }) {
  pauseOffscreen([root]);
  if (reduced) return;
  const rows = root.querySelector('.cwall__rows');
  if (!rows) return;
  const lean = { v: 0 };
  const skewTo = gsap.quickTo(lean, 'v', { duration: 0.45, ease: 'power3', onUpdate: () => rows.style.setProperty('--skew', `${lean.v.toFixed(2)}deg`) });
  let settle = 0;
  ScrollTrigger.create({
    trigger: root, start: 'top bottom', end: 'bottom top',
    onUpdate: (self) => {
      const v = gsap.utils.clamp(-7, 7, self.getVelocity() / (rtl ? 260 : -260)); // rows run the other way in RTL
      skewTo(v);
      clearTimeout(settle);
      settle = setTimeout(() => skewTo(0), 120);
    },
  });
}

// Privacy: highlight the section being read and fill the reading meter.
function privacy(root, { reduced }) {
  const box = root.querySelector('[data-pp-toc]');
  const links = [...root.querySelectorAll('[data-pp-link]')];
  const meter = root.querySelector('[data-pp-meter]');
  const doc = root.querySelector('.pp-doc');
  if (!links.length || !doc) return;
  const narrow = window.matchMedia('(max-width: 960px)');
  if (box && narrow.matches) box.open = false;
  const heads = links.map((link) => document.getElementById(link.getAttribute('href').slice(1))).filter(Boolean);
  let active = -1;
  const setActive = (index) => {
    if (index === active) return;
    active = index;
    links.forEach((link, i) => {
      link.classList.toggle('is-active', i === index);
      if (i === index) link.setAttribute('aria-current', 'location');
      else link.removeAttribute('aria-current');
    });
    // Keep the active entry visible inside the scrollable sidebar list.
    const list = links[index]?.closest('ol');
    if (list && !narrow.matches && list.scrollHeight > list.clientHeight) {
      const item = links[index];
      const top = item.offsetTop - list.offsetTop;
      if (top < list.scrollTop || top > list.scrollTop + list.clientHeight - item.offsetHeight) list.scrollTop = top - list.clientHeight / 2;
    }
  };
  heads.forEach((head, i) => ScrollTrigger.create({
    trigger: head, start: 'top 40%', end: 'top 40%',
    onEnter: () => setActive(i), onLeaveBack: () => setActive(Math.max(0, i - 1)),
  }));
  if (meter) {
    ScrollTrigger.create({
      trigger: doc, start: 'top 40%', end: 'bottom 70%',
      onUpdate: (self) => meter.style.setProperty('--pp-progress', self.progress.toFixed(4)),
    });
  }
  links.forEach((link, i) => link.addEventListener('click', (event) => {
    const head = heads[i];
    if (!head) return;
    event.preventDefault();
    event.stopPropagation(); // keep Lenis' global anchor handler (offset -100) from re-targeting the scroll
    // On phones the open contents list sits above the document: collapse it before measuring,
    // otherwise the target is computed with the list still open and lands far above the heading.
    if (narrow.matches && box) box.open = false;
    if (window.cordLenis) {
      window.cordLenis.resize?.();
      window.cordLenis.scrollTo(head, { duration: reduced ? 0 : 1.1 }); // Lenis already honours the heading scroll-margin-top
    } else head.scrollIntoView({ behavior: reduced ? 'auto' : 'smooth' });
    history.replaceState(null, '', `#${head.id}`);
    head.setAttribute('tabindex', '-1');
    head.focus({ preventScroll: true });
  }));
}

// Team: each name fills with light as its row crosses the middle band of the
// screen (a reading spotlight), so touch screens get the reveal hover gives.
function team(root, { reduced }) {
  const leaders = [...root.querySelectorAll('.leader')];
  if (!leaders.length) return;
  if (reduced) {
    leaders.forEach((leader) => leader.classList.add('is-lit'));
    return;
  }
  leaders.forEach((leader) => ScrollTrigger.create({
    trigger: leader.querySelector('.leader__row') || leader,
    start: 'top 64%',
    end: 'bottom 36%',
    toggleClass: { targets: leader, className: 'is-lit' },
  }));
}

// Packages: a floating section dock (the chip cloud scrolls away on a ~12k px page) that marks
// the category being read, plus a "read more" clamp for the rare card whose long description
// would stretch its whole row.
function packages(root, { reduced }) {
  const chips = [...root.querySelectorAll('a[href^="#"]')];
  const sections = chips.map((chip) => document.getElementById(chip.getAttribute('href').slice(1)));
  if (!chips.length || sections.some((section) => !section)) return;

  const dock = document.createElement('nav');
  dock.className = 'pk-dock';
  dock.setAttribute('aria-label', root.dataset.dockLabel || 'Packages');
  const track = document.createElement('div');
  track.className = 'pk-dock__track';
  const links = chips.map((chip, i) => {
    const link = document.createElement('a');
    link.className = 'pk-dock__link';
    link.href = chip.getAttribute('href');
    const num = document.createElement('b');
    num.setAttribute('aria-hidden', 'true');
    num.textContent = String(i + 1).padStart(2, '0');
    const label = document.createElement('span');
    label.textContent = (chip.querySelector('p') || chip).textContent.replace(/\s+/g, ' ').trim();
    link.append(num, label);
    track.append(link);
    return link;
  });
  dock.append(track);
  document.body.append(dock);

  let active = -1;
  const setActive = (index) => {
    if (index === active) return;
    active = index;
    [links, chips].forEach((group) => group.forEach((link, i) => {
      link.classList.toggle('is-active', i === index);
      if (i === index) link.setAttribute('aria-current', 'location');
      else link.removeAttribute('aria-current');
    }));
    const link = links[index];
    if (!link || !dock.classList.contains('is-shown')) return;
    // Keep the active entry centred in the (phone-width) scrollable dock: read, then one write.
    const t = track.getBoundingClientRect();
    const l = link.getBoundingClientRect();
    const delta = l.left + l.width / 2 - (t.left + t.width / 2);
    if (Math.abs(delta) > 2 && track.scrollWidth > track.clientWidth) track.scrollBy({ left: delta, behavior: reduced ? 'auto' : 'smooth' });
  };

  sections.forEach((section, i) => ScrollTrigger.create({
    trigger: section, start: 'top 45%', end: 'bottom 45%',
    onToggle: (self) => { if (self.isActive) setActive(i); },
  }));

  // Lenis' anchor offset (-100), the html scroll-padding (110px) and the section scroll-margin
  // (90px) stacked up and parked each title ~400px down. Scroll to a number instead, so the
  // section title lands just under the header + dock.
  const jump = (event, i) => {
    const section = sections[i];
    const title = section.querySelector('.packages-title') || section;
    event.preventDefault();
    event.stopPropagation(); // keep Lenis' global anchor handler from re-targeting the scroll
    const clear = window.innerWidth < 1100 ? 136 : 150;
    const y = Math.max(0, title.getBoundingClientRect().top + window.scrollY - clear);
    if (window.cordLenis) window.cordLenis.scrollTo(y, { duration: reduced ? 0 : 1.1 });
    else window.scrollTo({ top: y, behavior: reduced ? 'auto' : 'smooth' });
    history.replaceState(null, '', `#${section.id}`);
    const heading = section.querySelector('h2');
    if (heading) {
      heading.setAttribute('tabindex', '-1');
      heading.focus({ preventScroll: true });
    }
  };
  [links, chips].forEach((group) => group.forEach((link, i) => link.addEventListener('click', (event) => jump(event, i))));
  ScrollTrigger.create({
    trigger: sections[0], endTrigger: sections[sections.length - 1],
    start: 'top 75%', end: 'bottom 55%',
    onToggle: (self) => {
      dock.classList.toggle('is-shown', self.isActive);
      if (self.isActive && active > -1) { const keep = active; active = -1; setActive(keep); }
    },
    onUpdate: (self) => dock.style.setProperty('--pk-p', self.progress.toFixed(4)),
  });

  // Long descriptions: clamp the card to the height of its tallest neighbour (min 560px).
  const more = root.dataset.more || 'Read more';
  const less = root.dataset.less || 'Show less';
  const items = [...document.querySelectorAll('.pricing-palden .pricing-item')];
  const long = items.filter((item) => [...item.querySelectorAll('.pricing-feature-list :is(li, p)')]
    .some((row) => row.textContent.replace(/\s+/g, ' ').trim().length > 280));
  if (!long.length) return;
  const toggles = new Map();
  const clamp = () => {
    // Writes: drop earlier clamps and stop the row stretch so every card reports its own height.
    long.forEach((item) => item.classList.remove('is-clamped'));
    document.documentElement.classList.add('pk-measure');
    // Reads (one layout).
    const rows = new Map();
    items.forEach((item) => {
      const box = item.getBoundingClientRect();
      const key = Math.round(box.top + window.scrollY);
      if (!rows.has(key)) rows.set(key, []);
      rows.get(key).push({ item, h: box.height });
    });
    const plans = [];
    rows.forEach((row) => row.forEach(({ item, h }) => {
      if (!long.includes(item)) return;
      const others = row.filter((cell) => cell.item !== item).map((cell) => cell.h);
      const target = Math.max(560, ...others);
      const list = item.querySelector('.pricing-feature-list');
      if (list && h > target + 160) plans.push({ item, list, cut: list.getBoundingClientRect().height - (h - target) });
    }));
    // Writes.
    document.documentElement.classList.remove('pk-measure');
    plans.forEach(({ item, list, cut }, i) => {
      list.style.setProperty('--pk-clamp', `${Math.max(240, Math.round(cut))}px`);
      if (!list.id) list.id = `pk-more-${i + 1}`;
      let button = toggles.get(item);
      if (!button) {
        button = document.createElement('button');
        button.type = 'button';
        button.className = 'pk-more';
        button.setAttribute('aria-controls', list.id);
        button.addEventListener('click', () => {
          const open = item.classList.toggle('is-open');
          button.setAttribute('aria-expanded', String(open));
          button.textContent = open ? less : more;
          ScrollTrigger.refresh();
        });
        list.after(button);
        toggles.set(item, button);
      }
      const open = item.classList.contains('is-open');
      button.setAttribute('aria-expanded', String(open));
      button.textContent = open ? less : more;
      button.hidden = false;
      item.classList.add('is-clamped');
    });
    toggles.forEach((button, item) => { if (!plans.some((plan) => plan.item === item)) button.hidden = true; });
  };
  clamp();
  ScrollTrigger.refresh();
  let width = window.innerWidth;
  let timer = 0;
  window.addEventListener('resize', () => {
    if (window.innerWidth === width) return;
    width = window.innerWidth;
    clearTimeout(timer);
    timer = setTimeout(() => { clamp(); ScrollTrigger.refresh(); }, 220);
  }, { passive: true });
}

const PAGES = { lost, clients, privacy, team, packages };

export function initPages(_first, opts) {
  document.querySelectorAll('[data-polish]').forEach((root) => {
    const run = PAGES[root.dataset.polish];
    if (run && !root.dataset.polishReady) {
      root.dataset.polishReady = '1';
      run(root, opts);
    }
  });
}
