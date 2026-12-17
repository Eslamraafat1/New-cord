import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import { animate as animeAnimate } from 'animejs';
import { animate as motionAnimate } from 'motion';
import VanillaTilt from 'vanilla-tilt';

gsap.registerPlugin(ScrollTrigger);

/**
 * Initialize navigation dock, FAQ spring accordion, interactive accordion deck,
 * live timeline counter, drag-to-scroll gallery, 3D tilt, spotlights, magnetic buttons,
 * dual cursor ring, and scroll progress rail.
 */
export function initMicroInteractions({ reduced, finePointer, rtl, sign }) {
  // 1. Navigation Dock & Mobile Drawer
  const header = document.querySelector('.site-header');
  const dock = document.querySelector('.site-dock');
  const toggle = document.querySelector('.site-dock__toggle');
  const navContent = document.querySelector('#site-navigation');

  if (toggle && dock) {
    toggle.addEventListener('click', () => {
      const open = dock.classList.toggle('is-open');
      toggle.setAttribute('aria-expanded', String(open));
    });
    navContent?.querySelectorAll('a').forEach((link) => {
      link.addEventListener('click', () => {
        dock.classList.remove('is-open');
        toggle.setAttribute('aria-expanded', 'false');
      });
    });
    document.addEventListener('click', (e) => {
      if (!dock.contains(e.target) && dock.classList.contains('is-open')) {
        dock.classList.remove('is-open');
        toggle.setAttribute('aria-expanded', 'false');
      }
    });
  }

  const dockMenus = [...document.querySelectorAll('.dock-menu')];
  dockMenus.forEach((menu) => {
    menu.addEventListener('toggle', () => {
      if (menu.open) {
        dockMenus.forEach((other) => {
          if (other !== menu) other.open = false;
        });
      }
    });
  });
  document.addEventListener('click', (e) => {
    if (!e.target.closest('.dock-menu')) {
      dockMenus.forEach((m) => { m.open = false; });
    }
  });

  let priorY = window.scrollY;
  let navDirection = 0;
  let navTravel = 0;
  window.addEventListener(
    'scroll',
    () => {
      const y = window.scrollY;
      const delta = y - priorY;
      const nextDirection = Math.sign(delta);
      if (nextDirection && nextDirection !== navDirection) {
        navDirection = nextDirection;
        navTravel = 0;
      }
      navTravel += Math.abs(delta);
      header?.classList.toggle('is-scrolled', y > 35);
      if (dock) {
        if (y < 80 || (navDirection < 0 && navTravel > 8) || dock.classList.contains('is-open')) {
          dock.classList.remove('is-hidden');
          navTravel = 0;
        } else if (y > 180 && navDirection > 0 && navTravel > 28) {
          dock.classList.add('is-hidden');
          navTravel = 0;
        }
      }
      priorY = y;
    },
    { passive: true }
  );

  // 2. Client Marquee Duplication
  const logoTrack = document.querySelector('.logo-marquee__track');
  if (logoTrack && logoTrack.children.length && !logoTrack.dataset.seamless) {
    [...logoTrack.children].forEach((mark) => {
      const clone = mark.cloneNode(true);
      clone.setAttribute('aria-hidden', 'true');
      clone.querySelectorAll('img').forEach((image) => { image.alt = ''; });
      logoTrack.appendChild(clone);
    });
    logoTrack.dataset.seamless = 'true';
    logoTrack.style.animationDirection = rtl ? 'reverse' : 'normal';
  }

  // 3. FAQ Accordion & Pagination
  const faqItems = [...document.querySelectorAll('.faq-item')];
  faqItems.forEach((item) => {
    const button = item.querySelector('.faq-question');
    button?.addEventListener('click', () => {
      const open = item.classList.toggle('active');
      button.setAttribute('aria-expanded', String(open));
      if (open && !reduced) {
        animeAnimate(item, { scale: [0.985, 1], duration: 420, ease: 'out(3)' });
      }
    });
  });

  const faqPages = [...document.querySelectorAll('.faq-page')];
  const faqDots = [...document.querySelectorAll('.faq-dot')];
  let faqPage = 0;
  function showFaqPage(index) {
    if (!faqPages.length) return;
    faqPage = Math.max(0, Math.min(index, faqPages.length - 1));
    faqPages.forEach((page, i) => {
      page.style.display = i === faqPage ? 'grid' : 'none';
      if (i === faqPage && !reduced) {
        gsap.fromTo(
          page.querySelectorAll('.faq-item'),
          { autoAlpha: 0, x: sign * 28 },
          { autoAlpha: 1, x: 0, duration: 0.45, stagger: 0.06, ease: 'power3.out', clearProps: 'transform,opacity' }
        );
      }
    });
    faqDots.forEach((dot, i) => dot.classList.toggle('active', i === faqPage));
    const prev = document.querySelector('.faq-prev');
    const next = document.querySelector('.faq-next');
    if (prev) prev.disabled = faqPage === 0;
    if (next) next.disabled = faqPage === faqPages.length - 1;
    faqItems.forEach((item) => {
      item.classList.remove('active');
      item.querySelector('.faq-question')?.setAttribute('aria-expanded', 'false');
    });
  }
  document.querySelector('.faq-prev')?.addEventListener('click', () => showFaqPage(faqPage - 1));
  document.querySelector('.faq-next')?.addEventListener('click', () => showFaqPage(faqPage + 1));
  faqDots.forEach((dot) => dot.addEventListener('click', () => showFaqPage(Number(dot.dataset.dot))));

  // 4. Interactive Expanding Accordion Deck (About Us)
  document.querySelectorAll('[data-accordion-deck]').forEach((deck) => {
    const panels = [...deck.querySelectorAll('.deck-panel')];
    const activate = (target) => {
      panels.forEach((panel) => {
        const active = panel === target;
        panel.classList.toggle('is-active', active);
        panel.setAttribute('aria-expanded', String(active));
      });
    };
    panels.forEach((panel) => {
      panel.addEventListener('mouseenter', () => { if (finePointer) activate(panel); });
      panel.addEventListener('click', () => activate(panel));
      panel.addEventListener('keydown', (e) => {
        if (e.key === 'Enter' || e.key === ' ') {
          e.preventDefault();
          activate(panel);
        }
      });
    });
  });

  // 5. Live Scroll Counter for About Us Timeline
  const trendCounterEl = document.querySelector('[data-trend-current]');
  const trendNodes = [...document.querySelectorAll('.about-trend-node[data-trend-index]')];
  if (trendCounterEl && trendNodes.length) {
    const trendObserver = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) trendCounterEl.textContent = entry.target.dataset.trendIndex;
        });
      },
      { rootMargin: '-35% 0px -45% 0px', threshold: 0.1 }
    );
    trendNodes.forEach((node) => trendObserver.observe(node));
  }

  // 6. Portfolio Horizontal Drag-to-Scroll
  const projectGallery = document.querySelector('.project-gallery');
  if (projectGallery && finePointer) {
    let isDown = false;
    let startX = 0;
    let scrollLeft = 0;
    const galleryCursor = document.createElement('span');
    galleryCursor.className = 'project-gallery-cursor';
    galleryCursor.textContent = rtl ? 'اسحب للاستكشاف' : 'DRAG TO EXPLORE';
    galleryCursor.setAttribute('aria-hidden', 'true');
    document.body.appendChild(galleryCursor);
    gsap.set(galleryCursor, { xPercent: -50, yPercent: -50 });
    const cursorX = gsap.quickTo(galleryCursor, 'x', { duration: 0.2, ease: 'power3' });
    const cursorY = gsap.quickTo(galleryCursor, 'y', { duration: 0.2, ease: 'power3' });
    projectGallery.addEventListener('pointerenter', () => galleryCursor.classList.add('is-visible'));
    projectGallery.addEventListener('pointerleave', () => galleryCursor.classList.remove('is-visible'));
    projectGallery.addEventListener('pointermove', (event) => {
      cursorX(event.clientX);
      cursorY(event.clientY);
      const maxScroll = projectGallery.scrollWidth - projectGallery.clientWidth;
      projectGallery.closest('.home-portfolio')?.style.setProperty('--gallery-progress', String(maxScroll > 0 ? projectGallery.scrollLeft / maxScroll : 0));
    }, { passive: true });
    projectGallery.style.cursor = 'grab';
    projectGallery.addEventListener('mousedown', (e) => {
      if (e.target.closest('video, a, button')) return;
      isDown = true;
      projectGallery.style.cursor = 'grabbing';
      startX = e.pageX - projectGallery.offsetLeft;
      scrollLeft = projectGallery.scrollLeft;
    });
    window.addEventListener('mouseup', () => {
      if (!isDown) return;
      isDown = false;
      projectGallery.style.cursor = 'grab';
    });
    projectGallery.addEventListener('mousemove', (e) => {
      if (!isDown) return;
      e.preventDefault();
      const x = e.pageX - projectGallery.offsetLeft;
      projectGallery.scrollLeft = scrollLeft - (x - startX) * 1.4;
    });
  }

  // Small focus choreography on the redesigned project form, using Motion and Anime.js.
  document.querySelectorAll('#contact .contact-field').forEach((field) => {
    const target = field.querySelector('input,textarea');
    if (!target) return;
    target.addEventListener('focus', () => {
      if (reduced) return;
      motionAnimate(field, { x: rtl ? 3 : -3 }, { duration: 0.22, ease: 'easeOut' });
      animeAnimate(field, { scale: [1, 1.008], duration: 260, ease: 'out(3)' });
    });
    target.addEventListener('blur', () => {
      if (reduced) return;
      motionAnimate(field, { x: 0 }, { duration: 0.26, ease: 'easeOut' });
      animeAnimate(field, { scale: [1.008, 1], duration: 280, ease: 'out(3)' });
    });
  });

  if (reduced) return;

  // 7. Ambient Scroll Cue & Kinetic Icon Observer
  const scrollCue = document.querySelector('.hero-scroll-cue i');
  if (scrollCue) {
    motionAnimate(scrollCue, { y: [0, 11], opacity: [0.45, 1] }, { duration: 1.1, ease: 'easeInOut', repeat: Infinity, repeatType: 'mirror' });
  }

  const iconObserver = new IntersectionObserver(
    (entries, observer) => {
      entries.forEach(({ isIntersecting, target }) => {
        if (!isIntersecting) return;
        animeAnimate(target, { scale: [0.55, 1], rotate: ['-30deg', '0deg'], opacity: [0.25, 1], duration: 760, ease: 'out(4)' });
        observer.unobserve(target);
      });
    },
    { threshold: 0.3 }
  );
  document.querySelectorAll('.service-tile__icon,.story-card__symbol').forEach((icon) => iconObserver.observe(icon));

  // Trace simple inline SVG strokes and give icon badges a subtle signal pulse.
  document.querySelectorAll('.section-heading svg path,.eyebrow svg path,.social-link svg path').forEach((path) => {
    if (typeof path.getTotalLength !== 'function') return;
    const length = path.getTotalLength();
    path.style.strokeDasharray = `${length}`;
    path.style.strokeDashoffset = `${length}`;
    const observer = new IntersectionObserver(([entry], currentObserver) => {
      if (!entry.isIntersecting) return;
      animeAnimate(path, { strokeDashoffset: [length, 0], duration: 920, ease: 'out(3)' });
      currentObserver.disconnect();
    }, { threshold: 0.35 });
    observer.observe(path);
  });

  // 8. 3D Tilt (glare-free), Specular Spotlight, Magnetic CTAs & Dual Cursor Ring
  if (finePointer) {
    const tiltTargets = document.querySelectorAll(
      '[data-tilt-card],.service-tile,.journal-card,.insight-card,.project-card,.offer-item-card,.editorial-card,.case-feature-card,.product-grid,.single_post,.portfolio-item,.vm-card,.board-card,.client-tile,.features-box,.package-card,.methodology-card,.partner-card,.client-card'
    );
    if (tiltTargets.length) {
      VanillaTilt.init([...tiltTargets], { max: 8, speed: 400, glare: true, 'max-glare': 0.15, perspective: 1100, scale: 1.012 });
    }

    document.querySelectorAll('.spotlight-card,[data-tilt-card],.service-tile,.journal-card,.insight-card,.project-card,.offer-item-card,.editorial-card,.case-feature-card,.product-grid,.single_post,.board-card,.client-tile').forEach((card) => {
      card.addEventListener('pointermove', (event) => {
        const rect = card.getBoundingClientRect();
        card.style.setProperty('--pointer-x', `${event.clientX - rect.left}px`);
        card.style.setProperty('--pointer-y', `${event.clientY - rect.top}px`);
      });
    });

    document.querySelectorAll('.magnetic-link,.dock-link--contact,.agency-footer__contact,.section-heading__link,.contact-submit').forEach((button) => {
      button.addEventListener('pointerenter', () => {
        animeAnimate(button, { scale: [1, 1.045], duration: 360, ease: 'outElastic(1, .55)' });
      });
      button.addEventListener('pointermove', (event) => {
        const r = button.getBoundingClientRect();
        gsap.to(button, { x: (event.clientX - r.left - r.width / 2) * 0.12, y: (event.clientY - r.top - r.height / 2) * 0.12, duration: 0.24, ease: 'power3.out', overwrite: 'auto' });
      });
      button.addEventListener('pointerleave', () => {
        animeAnimate(button, { scale: [1.045, 1], duration: 420, ease: 'outElastic(1, .62)' });
        gsap.to(button, { x: 0, y: 0, duration: 0.6, ease: 'elastic.out(1, 0.42)' });
      });
    });

    const aura = document.createElement('span');
    aura.className = 'pointer-aura';
    aura.setAttribute('aria-hidden', 'true');
    document.body.appendChild(aura);
    const moveAuraX = gsap.quickTo(aura, 'x', { duration: 0.42, ease: 'power3' });
    const moveAuraY = gsap.quickTo(aura, 'y', { duration: 0.42, ease: 'power3' });

    const cursorRing = document.createElement('span');
    cursorRing.className = 'cord-cursor-ring';
    cursorRing.setAttribute('aria-hidden', 'true');
    document.body.appendChild(cursorRing);
    const moveRingX = gsap.quickTo(cursorRing, 'x', { duration: 0.22, ease: 'power3' });
    const moveRingY = gsap.quickTo(cursorRing, 'y', { duration: 0.22, ease: 'power3' });

    window.addEventListener(
      'pointermove',
      (event) => {
        moveAuraX(event.clientX - 110);
        moveAuraY(event.clientY - 110);
        moveRingX(event.clientX - 18);
        moveRingY(event.clientY - 18);
        aura.classList.add('is-visible');
        cursorRing.classList.add('is-visible');
      },
      { passive: true }
    );

    document.addEventListener('pointerleave', () => {
      aura.classList.remove('is-visible');
      cursorRing.classList.remove('is-visible');
    });

    document.querySelectorAll('a,button,.service-tile,.journal-card,.insight-card,.project-card,.offer-item-card,.editorial-card,.case-feature-card,.faq-question,.deck-panel').forEach((el) => {
      el.addEventListener('pointerenter', () => cursorRing.classList.add('is-active'));
      el.addEventListener('pointerleave', () => cursorRing.classList.remove('is-active'));
    });
  }

  // 9. Scroll Progress Rail
  const progress = document.createElement('span');
  progress.className = `scroll-progress${rtl ? ' scroll-progress--rtl' : ''}`;
  progress.setAttribute('aria-hidden', 'true');
  document.body.appendChild(progress);
  ScrollTrigger.create({
    trigger: document.documentElement,
    start: 'top top',
    end: 'bottom bottom',
    invalidateOnRefresh: true,
    onUpdate: (self) => gsap.set(progress, { scaleX: self.progress }),
  });
}
