import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

import { afterLoader } from './afterLoader';

gsap.registerPlugin(ScrollTrigger);

/**
 * Initialize responsive ScrollTrigger choreography using gsap.matchMedia()
 * and gsap.context() for 60fps GPU-composited animations.
 */
export function initScrollAnimations({ reduced, sign }) {
  initChapterRail();
  if (document.readyState !== 'complete') window.addEventListener('load', initChapterRail, { once: true });
  if (reduced) return null;

  const mm = gsap.matchMedia();

  mm.add(
    {
      isWide: '(min-width: 1025px)',
      isDesktop: '(min-width: 769px)',
      isMobile: '(max-width: 768px)',
    },
    (context) => {
      const { isWide, isMobile } = context.conditions;
      const xShift = isMobile ? 24 : 85;

      // Scrub-Unfolding Stacked Story Cards on Wide Desktop
      const storyCardsWrap = document.querySelector('.story-cards');
      const leadCard = document.querySelector('.story-card--lead');
      const secCard = document.querySelector('.story-card--secondary');
      if (isWide && storyCardsWrap && leadCard && secCard) {
        gsap.fromTo(
          leadCard,
          { y: 70, rotateZ: -sign * 3.5, scale: 0.94 },
          {
            y: 0,
            rotateZ: 0,
            scale: 1,
            ease: 'none',
            scrollTrigger: { trigger: storyCardsWrap, start: 'top 88%', end: 'center 55%', scrub: 0.9 },
          }
        );
        gsap.fromTo(
          secCard,
          { y: -70, rotateZ: sign * 3.5, scale: 0.94 },
          {
            y: 0,
            rotateZ: 0,
            scale: 1,
            ease: 'none',
            scrollTrigger: { trigger: storyCardsWrap, start: 'top 88%', end: 'center 55%', scrub: 0.9 },
          }
        );
      }

      // The pinned studio image shifts its light as each story card takes focus.
      const storyVisualTarget = document.querySelector('.story-visual');
      if (storyVisualTarget && storyCardsWrap) {
        storyCardsWrap.querySelectorAll('.story-card').forEach((card, index) => {
          ScrollTrigger.create({
            trigger: card,
            start: 'top 62%',
            end: 'bottom 38%',
            onEnter: () => setStoryBeat(card, index),
            onEnterBack: () => setStoryBeat(card, index),
          });
        });
      }

      function setStoryBeat(card, index) {
        storyVisualTarget.dataset.storyBeat = String(index + 1);
        storyCardsWrap.querySelectorAll('.story-card').forEach((item) => item.classList.toggle('is-story-active', item === card));
        gsap.fromTo(storyVisualTarget, { rotateZ: index ? 1 : -1, scale: 0.985 }, {
          rotateZ: 0, scale: 1, duration: 0.8, ease: 'power3.out', clearProps: 'transform',
        });
      }

      // Story Visual: 3D Iris / Curtain Open + Stamp Scrub
      const storyVisual = document.querySelector('.story-visual');
      if (storyVisual) {
        gsap.fromTo(
          storyVisual,
          { autoAlpha: 0.8, scale: 0.9, clipPath: 'inset(14% 12% 14% 12% round 40px)', rotateY: sign * -8 },
          {
            autoAlpha: 1,
            scale: 1,
            clipPath: 'inset(0% 0% 0% 0% round 28px)',
            rotateY: 0,
            duration: 1.1,
            ease: 'power3.out',
            clearProps: 'clipPath,transform',
            scrollTrigger: { trigger: storyVisual, start: 'top 86%', once: true },
          }
        );
        const stamp = storyVisual.querySelector('.story-visual__stamp');
        if (stamp) {
          gsap.fromTo(
            stamp,
            { y: 20 },
            { y: -26, ease: 'none', scrollTrigger: { trigger: storyVisual, start: 'top bottom', end: 'bottom top', scrub: 1 } }
          );
        }
      }

      // Story Rule Line Expand
      document.querySelectorAll('.story-heading__rule').forEach((rule) => {
        gsap.fromTo(
          rule,
          { scaleX: 0 },
          { scaleX: 1, duration: 0.9, ease: 'power3.out', scrollTrigger: { trigger: rule, start: 'top 90%', once: true } }
        );
      });

      // Opposite-Side Sliding & Fanning Cards
      document.querySelectorAll('.contact-editorial__intro').forEach((el) => {
        gsap.fromTo(
          el,
          { autoAlpha: 0.8, x: -sign * xShift, y: 36, rotateZ: -sign * 2.5, rotateY: sign * 8, clipPath: 'inset(0 10% 0 0 round 24px)' },
          {
            autoAlpha: 1,
            x: 0,
            y: 0,
            rotateZ: 0,
            rotateY: 0,
            clipPath: 'inset(0 0% 0 0 round 24px)',
            duration: 0.95,
            ease: 'power3.out',
            clearProps: 'clipPath,transform',
            scrollTrigger: { trigger: el, start: 'top 88%', once: true },
          }
        );
      });

      document.querySelectorAll('.contact-form-shell').forEach((el) => {
        gsap.fromTo(
          el,
          { autoAlpha: 0.8, x: sign * xShift, y: -20, rotateZ: sign * 2.5, rotateY: -sign * 8, clipPath: 'inset(0 0 0 10% round 24px)' },
          {
            autoAlpha: 1,
            x: 0,
            y: 0,
            rotateZ: 0,
            rotateY: 0,
            clipPath: 'inset(0 0 0 0% round 24px)',
            duration: 0.95,
            ease: 'power3.out',
            clearProps: 'clipPath,transform',
            scrollTrigger: { trigger: el, start: 'top 88%', once: true },
          }
        );
      });

      // ScrollTrigger.batch gives real group choreography as cards enter the
      // viewport together. Starting styles are applied onEnter, so off-screen
      // content remains readable if JS initializes late or a user jumps down.
      const animatedItems = new Set();
      const batchReveal = (selector, from, options = {}) => {
        const items = gsap.utils.toArray(selector).filter((item) => !animatedItems.has(item) && !item.parentElement?.classList.contains('is-scroll-stack'));
        if (!items.length) return;
        items.forEach((item) => animatedItems.add(item));
        ScrollTrigger.batch(items, {
          start: options.start || 'top 91%',
          interval: 0.09,
          batchMax: isMobile ? 2 : 4,
          once: true,
          onEnter: (batch) => {
            gsap.fromTo(batch, from, {
              autoAlpha: 1,
              x: 0,
              y: 0,
              scale: 1,
              rotateX: 0,
              rotateY: 0,
              rotateZ: 0,
              clipPath: options.clipTo || 'inset(0 0 0% 0 round 0px)',
              duration: options.duration || 0.9,
              stagger: options.stagger || { each: isMobile ? 0.11 : 0.14, from: 'start' },
              ease: options.ease || 'power4.out',
              clearProps: 'clipPath,transform,opacity,visibility',
              overwrite: 'auto',
            });
          },
        });
      };

      // Every content family gets its own entrance language.
      batchReveal('.services-bento .service-tile', {
        autoAlpha: 0, y: isMobile ? 74 : 112, scale: 0.88, rotateX: 13,
        clipPath: 'inset(0 0 20% 0 round 26px)', transformOrigin: '50% 100%',
      }, { stagger: { each: isMobile ? 0.13 : 0.17 } });

      batchReveal('.story-stats .story-stat', {
        autoAlpha: 0, y: 72, scale: 0.72, rotateX: -18, transformOrigin: '50% 100%',
      }, { stagger: { each: 0.1 }, duration: 0.75, ease: 'back.out(1.5)' });

      batchReveal('.home-clients .client-mark.client-tile', {
        autoAlpha: 0, y: 46, scale: 0.86, rotateZ: (i) => (i % 2 ? -sign : sign) * 1.4,
      }, { stagger: { each: isMobile ? 0.08 : 0.1 }, duration: 0.85, ease: 'power3.out' });

      // Homepage chapters each get a different motion signature. The card
      // reveals above stay intact; these animate only their inner details.
      if (document.querySelector('.cord-home')) {
        document.querySelectorAll('.service-tile').forEach((tile, index) => {
          const icon = tile.querySelector('.service-tile__icon');
          const arrow = tile.querySelector('.service-tile__arrow');
          if (icon) gsap.fromTo(icon, { y: 18, rotate: -24, scale: 0.45 }, {
            y: 0, rotate: 0, scale: 1, duration: 0.8, delay: index * 0.07,
            ease: 'back.out(1.8)', clearProps: 'transform',
            scrollTrigger: { trigger: tile, start: 'top 88%', once: true },
          });
          if (arrow) gsap.to(arrow, {
            x: sign * 5, y: -5, duration: 0.9, yoyo: true, repeat: -1, ease: 'sine.inOut',
            scrollTrigger: { trigger: tile, start: 'top bottom', end: 'bottom top', toggleActions: 'play pause resume pause' },
          });
        });

        // Contact: fields cascade into their glass tray.
        document.querySelectorAll('.contact-form label').forEach((field, index) => {
          gsap.fromTo(field, { y: 22, autoAlpha: 0 }, {
            y: 0, autoAlpha: 1, duration: 0.55, delay: index * 0.07, ease: 'power3.out',
            clearProps: 'transform,opacity,visibility',
            scrollTrigger: { trigger: '.contact-form-shell', start: 'top 82%', once: true },
          });
        });
      }

      batchReveal('.editorial-grid .editorial-card', {
        autoAlpha: 0, y: isMobile ? 82 : 118, scale: 0.9, rotateX: 10,
        clipPath: 'inset(0 0 24% 0 round 28px)', transformOrigin: '50% 100%',
      }, { stagger: { each: isMobile ? 0.12 : 0.16 }, duration: 1 });

      batchReveal('.offer-inquiry__intro', {
        autoAlpha: 0, x: -sign * (isMobile ? 20 : 58), y: 28, rotateZ: -sign * 1.2,
      }, { duration: 0.9 });

      batchReveal('.offer-inquiry__panel', {
        autoAlpha: 0, x: sign * (isMobile ? 20 : 58), y: 42, scale: 0.96,
        clipPath: 'inset(0 0 12% 0 round 28px)',
      }, { duration: 1 });

      batchReveal('.method-stage .method', {
        autoAlpha: 0, y: isMobile ? 55 : 82, scale: 0.94, clipPath: 'inset(0 0 20% 0 round 18px)',
      }, { stagger: { each: 0.1 } });

      batchReveal('.clients-mosaic .client-tile', {
        autoAlpha: 0, y: 54, scale: 0.82, rotateY: (i) => (i % 2 ? -1 : 1) * 10,
      }, { stagger: { each: 0.11 }, duration: 0.8, ease: 'back.out(1.25)' });

      // Page heroes are in view at load: on a first visit their entrance waits for the
      // preloader to lift (context.add keeps the tweens inside this matchMedia context).
      afterLoader(() => context.add(() => batchReveal('.editorial-hero__inner,.breadcrumb_area_two .breadcrumb_inner,.page__cover--inner', {
        autoAlpha: 0, y: 72, scale: 0.96, clipPath: 'inset(0 0 14% 0 round 28px)',
      }, { duration: 1.1, start: 'top 96%' })));

      batchReveal('.story-heading,.section-heading', {
        autoAlpha: 0, y: 50, clipPath: 'inset(0 0 14% 0)',
      }, { duration: 0.9, start: 'top 92%' });

      batchReveal('.client-mark', {
        autoAlpha: 0, y: 34, scale: 0.68, rotateZ: (i) => (i % 2 ? 1 : -1) * 4,
        transformOrigin: '50% 100%',
      }, { stagger: { each: 0.07 }, duration: 0.8, ease: 'back.out(1.65)' });

      // Legacy inner pages use their own editorial and package markup. Keep
      // their real Blade output intact while giving each content family a
      // tailored entrance instead of inheriting the old template animation.
      batchReveal('.pricing-item,.package-section .packages-title', {
        autoAlpha: 0, y: isMobile ? 66 : 104, scale: 0.91, rotateX: 10,
        clipPath: 'inset(0 0 18% 0 round 24px)', transformOrigin: '50% 100%',
      }, { stagger: { each: isMobile ? 0.1 : 0.14 }, duration: 0.95 });

      batchReveal('.about-services > *', {
        autoAlpha: 0, y: isMobile ? 52 : 82, scale: 0.95,
        clipPath: 'inset(0 0 12% 0 round 20px)',
      }, { stagger: { each: 0.12 }, duration: 0.9 });

      batchReveal('#page-content > section > .container > .row > div', {
        autoAlpha: 0, x: (i) => (i % 2 ? -sign : sign) * (isMobile ? 20 : 46), y: 34,
        clipPath: 'inset(0 0 10% 0 round 18px)',
      }, { stagger: { each: 0.09 }, duration: 0.9, start: 'top 93%' });

      // Give every major section its own moving light and a directional
      // copper scanline. These are scroll-linked accents, so the page feels
      // choreographed as one experience instead of a stack of isolated fades.
      const sceneSections = new Set(document.querySelectorAll(
        '.section-stage,.editorial-hero,.editorial-listing,.agency-footer,#page-content > section'
      ));
      sceneSections.forEach((section) => {
        if (!section.querySelector(':scope > .section-scanline')) {
          const scanline = document.createElement('span');
          scanline.className = 'section-scanline';
          scanline.setAttribute('aria-hidden', 'true');
          section.appendChild(scanline);
          gsap.fromTo(scanline, { scaleX: 0 }, {
            scaleX: 1,
            ease: 'none',
            scrollTrigger: {
              trigger: section,
              start: 'top 82%',
              end: 'top 24%',
              scrub: 0.7,
              invalidateOnRefresh: true,
            },
          });
        }

        if (!section.dataset.scenePointerBound && !isMobile && window.matchMedia('(hover: hover) and (pointer: fine)').matches) {
          section.dataset.scenePointerBound = 'true';
          section.addEventListener('pointermove', (event) => {
            const bounds = section.getBoundingClientRect();
            section.style.setProperty('--scene-x', `${event.clientX - bounds.left}px`);
            section.style.setProperty('--scene-y', `${event.clientY - bounds.top}px`);
          }, { passive: true });
        }
      });

      // A separate rhythm for section markers: they bloom, then keep a slow
      // orbit while the associated chapter is in view.
      document.querySelectorAll('.section-heading .eyebrow i,.story-heading .eyebrow i,.editorial-hero__eyebrow i').forEach((marker) => {
        gsap.fromTo(marker, { scale: 0, rotate: -90 }, {
          scale: 1,
          rotate: 0,
          duration: 0.65,
          ease: 'back.out(2)',
          clearProps: 'transform',
          scrollTrigger: { trigger: marker, start: 'top 92%', once: true },
        });
      });

      const remainingTargets = document.querySelectorAll(
        '.grid-item,.agency-footer__lead,.agency-footer__brand,.agency-footer__nav,.agency-footer__offices,.agency-footer__trust,.agency-footer__newsletter'
      );
      remainingTargets.forEach((element) => {
        if ([...animatedItems].some((animated) => animated === element || element.contains(animated))) return;
        const fromX = (animatedItems.size % 2 === 0 ? sign : -sign) * (isMobile ? 20 : 42);
        batchReveal(element, {
          autoAlpha: 0, x: fromX, y: 46, scale: 0.96,
          clipPath: 'inset(0 0 12% 0 round 18px)',
        }, { duration: 0.9 });
      });

      // Gentle Media Depth Parallax
      document.querySelectorAll('.editorial-card__media,.story-visual__image').forEach((frame) => {
        gsap.fromTo(
          frame,
          { y: -12 },
          { y: 12, ease: 'none', scrollTrigger: { trigger: frame, start: 'top bottom', end: 'bottom top', scrub: 0.85 } }
        );
      });
    }
  );

  // Safety guard: ensure all reveal targets become visible even if user jumps.
  // Only elements with an inline opacity can be stuck, so the scan stays cheap;
  // all reads happen before the single write so no check forces a restyle.
  window.setTimeout(() => {
    const stuck = [...document.querySelectorAll('.cord-home [style*="opacity"], #page-content [style*="opacity"], .agency-footer [style*="opacity"]')]
      .filter((el) => getComputedStyle(el).opacity === '0');
    if (stuck.length) gsap.set(stuck, { clearProps: 'opacity,visibility,transform,clipPath' });
  }, 2400);

  return mm;
}

function initChapterRail() {
  const home = document.querySelector('.cord-home');
  if (!home || document.querySelector('.chapter-rail')) return;

  const chapters = [...home.querySelectorAll(':scope > section[id]')]
    .map((section) => ({
      section,
      title: section.querySelector('h1,h2')?.textContent.trim() || section.getAttribute('aria-label') || section.id,
    }))
    .filter(({ title }) => title);
  if (chapters.length < 3) return;

  const rail = document.createElement('nav');
  rail.className = 'chapter-rail';
  rail.setAttribute('aria-label', document.documentElement.dir === 'rtl' ? 'فصول الصفحة' : 'Page chapters');
  chapters.forEach(({ section, title }, index) => {
    const link = document.createElement('a');
    link.className = 'chapter-rail__link';
    link.href = `#${section.id}`;
    link.setAttribute('aria-label', title);
    link.setAttribute('title', title);
    link.innerHTML = `<span class="chapter-rail__dot" aria-hidden="true"></span><span class="chapter-rail__label"></span><span class="chapter-rail__number" aria-hidden="true">${String(index + 1).padStart(2, '0')}</span>`;
    link.querySelector('.chapter-rail__label').textContent = title;
    link.addEventListener('click', (event) => {
      event.preventDefault();
      if (window.cordLenis) window.cordLenis.scrollTo(section, { offset: -108, duration: 1.25 });
      else section.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });
    rail.appendChild(link);
    ScrollTrigger.create({
      trigger: section,
      start: 'top center',
      end: 'bottom center',
      onToggle: ({ isActive }) => {
        link.classList.toggle('is-active', isActive);
        if (isActive) link.setAttribute('aria-current', 'location');
        else link.removeAttribute('aria-current');
      },
    });
  });

  document.body.appendChild(rail);
  ScrollTrigger.create({
    trigger: document.documentElement,
    start: 'top top',
    end: 'bottom bottom',
    onUpdate: (self) => rail.style.setProperty('--chapter-progress', self.progress),
  });
}
