import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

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

      // Pinned Horizontal Portfolio Showcase on Wide Desktop
      const portfolioSection = document.querySelector('.home-portfolio');
      const gallery = portfolioSection?.querySelector('.project-gallery');
      if (isWide && portfolioSection && gallery && gallery.children.length > 2) {
        portfolioSection.classList.add('is-pinned-desktop');
        const getScrollAmount = () => -(gallery.scrollWidth - portfolioSection.clientWidth + 120);
        if (getScrollAmount() < -60) {
          gsap.to(gallery, {
            x: () => (sign === 1 ? getScrollAmount() : -getScrollAmount()),
            ease: 'none',
            scrollTrigger: {
              trigger: portfolioSection,
              start: 'top top+=40',
              end: () => `+=${Math.abs(getScrollAmount()) + 280}`,
              pin: true,
              scrub: 1,
              invalidateOnRefresh: true,
              onUpdate: (self) => portfolioSection.style.setProperty('--gallery-progress', self.progress),
            },
          });
        }
      }

      // Story Visual: 3D Iris / Curtain Open + Stamp Scrub
      const storyVisual = document.querySelector('.story-visual');
      if (storyVisual) {
        gsap.fromTo(
          storyVisual,
          { autoAlpha: 0, scale: 0.9, clipPath: 'inset(14% 12% 14% 12% round 40px)', rotateY: sign * -8 },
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
          { autoAlpha: 0, x: -sign * xShift, y: 36, rotateZ: -sign * 2.5, rotateY: sign * 8, clipPath: 'inset(0 10% 0 0 round 24px)' },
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
          { autoAlpha: 0, x: sign * xShift, y: -20, rotateZ: sign * 2.5, rotateY: -sign * 8, clipPath: 'inset(0 0 0 10% round 24px)' },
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
        const items = gsap.utils.toArray(selector).filter((item) => !animatedItems.has(item));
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

      batchReveal('.journal-grid .journal-card', {
        autoAlpha: 0, y: isMobile ? 66 : 96, scale: 0.92, rotateZ: (i) => (i % 2 ? 1 : -1) * 1.1,
        clipPath: 'inset(0 0 18% 0 round 24px)',
      }, { stagger: { each: isMobile ? 0.14 : 0.19 }, duration: 1 });

      batchReveal('.insights-track .insight-card', {
        autoAlpha: 0, x: (i) => (i % 2 ? -sign : sign) * (isMobile ? 52 : 92), y: 34, scale: 0.94,
        clipPath: 'inset(0 8% 10% 8% round 22px)',
      }, { stagger: { each: isMobile ? 0.12 : 0.16 } });

      batchReveal('.project-gallery .project-card', {
        autoAlpha: 0, x: (i) => (i % 2 ? -sign : sign) * (isMobile ? 56 : 104), rotateY: (i) => (i % 2 ? -sign : sign) * 12,
        scale: 0.9, clipPath: 'inset(0 12% 0 12% round 26px)',
      }, { stagger: { each: 0.16 }, duration: 1.05 });

      batchReveal('.story-stats .story-stat', {
        autoAlpha: 0, y: 72, scale: 0.72, rotateX: -18, transformOrigin: '50% 100%',
      }, { stagger: { each: 0.1 }, duration: 0.75, ease: 'back.out(1.5)' });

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

        // Journal: image shutters lift first, then the date and headline track in.
        document.querySelectorAll('.journal-card').forEach((card, index) => {
          const image = card.querySelector('.journal-card__media img');
          const meta = card.querySelector('.journal-card__meta');
          const title = card.querySelector('h3');
          const tl = gsap.timeline({
            scrollTrigger: { trigger: card, start: 'top 88%', once: true },
            defaults: { ease: 'power3.out' },
          });
          if (image) tl.fromTo(image, { clipPath: 'inset(100% 0 0 0)', scale: 1.14 }, {
            clipPath: 'inset(0% 0 0 0)', scale: 1, duration: 0.95, clearProps: 'clipPath,transform',
          });
          if (meta) tl.fromTo(meta, { y: 15, autoAlpha: 0 }, {
            y: 0, autoAlpha: 1, duration: 0.42, clearProps: 'transform,opacity,visibility',
          }, '-=0.28');
          if (title) tl.fromTo(title, { y: 20, autoAlpha: 0 }, {
            y: 0, autoAlpha: 1, duration: 0.54, clearProps: 'transform,opacity,visibility',
          }, '-=0.2');
          if (index % 2) card.dataset.motionSide = 'reverse';
        });

        // FAQ image breathes against its fixed frame; active answer gets a soft spring.
        const faqImage = document.querySelector('.faq-editorial__visual img');
        if (faqImage) gsap.fromTo(faqImage, { scale: 1.18, yPercent: 5 }, {
          scale: 1, yPercent: -4, ease: 'none',
          scrollTrigger: { trigger: '.home-faq', start: 'top bottom', end: 'bottom top', scrub: 0.8 },
        });
        document.querySelectorAll('.faq-item').forEach((item) => {
          const question = item.querySelector('.faq-question');
          const marker = question?.querySelector('span');
          if (!question || !marker) return;
          const observer = new MutationObserver(() => {
            const active = item.classList.contains('active') || question.getAttribute('aria-expanded') === 'true';
            gsap.to(marker, { rotate: active ? 135 : 0, scale: active ? 1.15 : 1, duration: 0.38, ease: 'back.out(2)' });
          });
          observer.observe(item, { attributes: true, attributeFilter: ['class'] });
          observer.observe(question, { attributes: true, attributeFilter: ['aria-expanded'] });
        });

        // Marketing insight cards enter as a left-to-right / right-to-left signal wave.
        document.querySelectorAll('.insight-card').forEach((card, index) => {
          const media = card.querySelector('.insight-card__media');
          const body = card.querySelector('.insight-card__meta,h3');
          if (media) gsap.fromTo(media, {
            clipPath: index % 2 ? 'inset(0 0 0 100% round 22px)' : 'inset(0 100% 0 0 round 22px)',
            scale: 1.08,
          }, {
            clipPath: 'inset(0 0 0 0 round 22px)', scale: 1, duration: 1.05,
            ease: 'power4.out', clearProps: 'clipPath,transform',
            scrollTrigger: { trigger: card, start: 'top 88%', once: true },
          });
          if (body) gsap.fromTo(body, { x: (index % 2 ? -1 : 1) * sign * 24, autoAlpha: 0 }, {
            x: 0, autoAlpha: 1, duration: 0.7, delay: 0.16, ease: 'power3.out',
            clearProps: 'transform,opacity,visibility', scrollTrigger: { trigger: card, start: 'top 88%', once: true },
          });
        });

        // Selected work: edge-to-edge crop reveal; the pinned rail remains native and touch-scrollable.
        document.querySelectorAll('.project-card__media img,.project-card__media video').forEach((media, index) => {
          gsap.fromTo(media, {
            clipPath: index % 2 ? 'inset(0 0 0 28% round 26px)' : 'inset(0 28% 0 0 round 26px)',
            scale: 0.94,
          }, {
            clipPath: 'inset(0 0 0 0 round 26px)', scale: 1, duration: 1.1,
            ease: 'power4.out', clearProps: 'clipPath,transform',
            scrollTrigger: { trigger: media, start: 'top 86%', once: true },
          });
        });

        // Contact: fields cascade into their glass tray; the map resolves from monochrome to color.
        document.querySelectorAll('.contact-form label').forEach((field, index) => {
          gsap.fromTo(field, { y: 22, autoAlpha: 0 }, {
            y: 0, autoAlpha: 1, duration: 0.55, delay: index * 0.07, ease: 'power3.out',
            clearProps: 'transform,opacity,visibility',
            scrollTrigger: { trigger: '.contact-form-shell', start: 'top 82%', once: true },
          });
        });
        const mapShell = document.querySelector('.home-contact .contact-map-shell');
        if (mapShell) gsap.fromTo(mapShell, { y: 38, autoAlpha: 0, scale: 0.98 }, {
          y: 0, autoAlpha: 1, scale: 1, duration: 0.9, ease: 'power3.out',
          clearProps: 'all', scrollTrigger: { trigger: mapShell, start: 'top 94%', once: true },
        });
      }

      batchReveal('.editorial-grid .editorial-card', {
        autoAlpha: 0, y: isMobile ? 82 : 118, scale: 0.9, rotateX: 10,
        clipPath: 'inset(0 0 24% 0 round 28px)', transformOrigin: '50% 100%',
      }, { stagger: { each: isMobile ? 0.12 : 0.16 }, duration: 1 });

      batchReveal('.case-gallery__grid .case-feature-card', {
        autoAlpha: 0, y: isMobile ? 90 : 130, scale: 0.87, rotateZ: (i) => (i % 2 ? 1 : -1) * 1.8,
        clipPath: 'inset(0 0 28% 0 round 34px)', transformOrigin: '50% 100%',
      }, { stagger: { each: 0.19 }, duration: 1.1 });

      batchReveal('.portfolio_area_two .product-grid,.portfolio_area_two .portfolio-item,.portfolio_area_two .sin-portfolio', {
        autoAlpha: 0, y: isMobile ? 72 : 100, scale: 0.9, rotateX: 9,
        clipPath: 'inset(0 0 18% 0 round 22px)', transformOrigin: '50% 100%',
      }, { stagger: { each: 0.12 }, duration: 0.95 });

      batchReveal('.portfolio_area_two .single_post', {
        autoAlpha: 0, y: isMobile ? 80 : 112, scale: 0.9, rotateX: 11,
        clipPath: 'inset(0 0 22% 0 round 24px)', transformOrigin: '50% 100%',
      }, { stagger: { each: 0.14 }, duration: 1.05 });

      // Service detail pages receive their own editorial chapter choreography.
      batchReveal('.offer-hero__meta,.offer-hero h1,.offer-hero__description,.offer-hero__cta,.offer-hero__side', {
        autoAlpha: 0, y: isMobile ? 30 : 58, x: (i) => (i % 2 ? -sign : sign) * (isMobile ? 10 : 24),
        clipPath: 'inset(0 0 18% 0 round 12px)',
      }, { stagger: { each: isMobile ? 0.08 : 0.12 }, duration: 0.86, start: 'top 96%' });

      batchReveal('.offer-product__visual', {
        autoAlpha: 0, x: (i) => (i % 2 ? -sign : sign) * (isMobile ? 20 : 58),
        y: isMobile ? 35 : 0, scale: 0.92, clipPath: 'inset(8% 8% 8% 8% round 30px)',
      }, { stagger: { each: 0.18 }, duration: 1.05 });

      batchReveal('.offer-product__body', {
        autoAlpha: 0, x: (i) => (i % 2 ? sign : -sign) * (isMobile ? 16 : 46), y: 32,
        clipPath: 'inset(0 0 12% 0 round 20px)',
      }, { stagger: { each: 0.18 }, duration: 0.95 });

      batchReveal('.offer-item-card', {
        autoAlpha: 0, y: isMobile ? 48 : 72, scale: 0.92, rotateX: 9,
        clipPath: 'inset(0 0 16% 0 round 20px)', transformOrigin: '50% 100%',
      }, { stagger: { each: isMobile ? 0.08 : 0.12 }, duration: 0.85 });

      batchReveal('.offer-inquiry__intro', {
        autoAlpha: 0, x: -sign * (isMobile ? 20 : 58), y: 28, rotateZ: -sign * 1.2,
      }, { duration: 0.9 });

      batchReveal('.offer-inquiry__panel', {
        autoAlpha: 0, x: sign * (isMobile ? 20 : 58), y: 42, scale: 0.96,
        clipPath: 'inset(0 0 12% 0 round 28px)',
      }, { duration: 1 });

      batchReveal('.vm-grid .vm-card', {
        autoAlpha: 0, x: (i) => (i % 2 ? -sign : sign) * (isMobile ? 36 : 76), y: 48,
        scale: 0.95, clipPath: 'inset(0 8% 0 8% round 28px)',
      }, { stagger: { each: 0.18 } });

      batchReveal('.creative-accordion-deck .deck-panel', {
        autoAlpha: 0, x: (i) => (i % 2 ? -sign : sign) * 48, scale: 0.9, rotateY: (i) => (i % 2 ? -sign : sign) * 14,
      }, { stagger: { each: 0.12 } });

      batchReveal('.about-trends-timeline .about-trend-node,.method-stage .method', {
        autoAlpha: 0, y: isMobile ? 55 : 82, scale: 0.94, clipPath: 'inset(0 0 20% 0 round 18px)',
      }, { stagger: { each: 0.1 } });

      batchReveal('.board-grid .board-card,.clients-mosaic .client-tile', {
        autoAlpha: 0, y: 54, scale: 0.82, rotateY: (i) => (i % 2 ? -1 : 1) * 10,
      }, { stagger: { each: 0.11 }, duration: 0.8, ease: 'back.out(1.25)' });

      // Non-card page sections each use a distinct, lower amplitude reveal.
      batchReveal('.editorial-hero__inner,.top-banner .banner-caption,.breadcrumb_area_two .breadcrumb_inner,.page__cover--inner', {
        autoAlpha: 0, y: 72, scale: 0.96, clipPath: 'inset(0 0 14% 0 round 28px)',
      }, { duration: 1.1, start: 'top 96%' });

      batchReveal('.story-heading,.section-heading', {
        autoAlpha: 0, y: 50, clipPath: 'inset(0 0 14% 0)',
      }, { duration: 0.9, start: 'top 92%' });

      batchReveal('.faq-editorial__visual,.single-blog-img', {
        autoAlpha: 0, scale: 0.86, clipPath: 'inset(12% 8% 12% 8% round 30px)',
      }, { duration: 1.15 });

      batchReveal('.faq-editorial__content,.single-blog-desc,.methodology-section,.about-section', {
        autoAlpha: 0, x: sign * (isMobile ? 22 : 48), y: 54, clipPath: 'inset(0 0 16% 0 round 24px)',
      }, { duration: 1 });

      batchReveal('.faq-item', {
        autoAlpha: 0, y: 38, scale: 0.98, clipPath: 'inset(0 0 12% 0 round 16px)',
      }, { stagger: { each: 0.08 }, duration: 0.72 });

      batchReveal('.client-mark,.client-ribbon__item', {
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

      batchReveal('.portfolio_area_two .section_title_two,.latest-blog-slider .news,.team-member,.service-card,.about-services > *', {
        autoAlpha: 0, y: isMobile ? 52 : 82, scale: 0.95,
        clipPath: 'inset(0 0 12% 0 round 20px)',
      }, { stagger: { each: 0.12 }, duration: 0.9 });

      batchReveal('.cs-hero,.cs-overview,.cs-story-section,.case-study-content > *,#page-content > section > .container > .row > div', {
        autoAlpha: 0, x: (i) => (i % 2 ? -sign : sign) * (isMobile ? 20 : 46), y: 34,
        clipPath: 'inset(0 0 10% 0 round 18px)',
      }, { stagger: { each: 0.09 }, duration: 0.9, start: 'top 93%' });

      // Give every major section its own moving light and a directional
      // copper scanline. These are scroll-linked accents, so the page feels
      // choreographed as one experience instead of a stack of isolated fades.
      const sceneSections = new Set(document.querySelectorAll(
        '.section-stage,.editorial-hero,.editorial-listing,.case-gallery,.agency-footer,.about-overview-stage,.about-trends-stage,.about-profile-cta,#page-content > section'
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
        '.news1,.grid-item,.case-study,.contact-main,.contact-info,.features-box,.package-card,.methodology-card,.partner-card,.client-card,.agency-footer__lead,.agency-footer__brand,.agency-footer__nav,.agency-footer__offices,.agency-footer__trust,.agency-footer__newsletter,.about-profile-card'
      );
      remainingTargets.forEach((element) => {
        if ([...animatedItems].some((animated) => animated === element || element.contains(animated))) return;
        const fromX = (animatedItems.size % 2 === 0 ? sign : -sign) * (isMobile ? 20 : 42);
        batchReveal(element, {
          autoAlpha: 0, x: fromX, y: 46, scale: 0.96,
          clipPath: 'inset(0 0 12% 0 round 18px)',
        }, { duration: 0.9 });
      });

      // Animated Count-Up Metrics
      document.querySelectorAll('[data-count-up]').forEach((node) => {
        const original = node.textContent.trim();
        const numeric = Number(original.replace(/[^\d.-]/g, ''));
        if (!Number.isFinite(numeric) || !numeric) return;
        const suffix = original.replace(/[\d.,\s-]/g, '');
        const counter = { value: 0 };
        gsap.to(counter, {
          value: numeric,
          duration: 1.9,
          ease: 'power2.out',
          snap: { value: 1 },
          onUpdate: () => {
            node.textContent = `${Math.round(counter.value).toLocaleString()}${suffix}`;
          },
          scrollTrigger: { trigger: node, start: 'top 90%', once: true },
        });
      });

      // Gentle Media Depth Parallax
      document.querySelectorAll('.editorial-card__media,.case-feature-card__image,.story-visual__image,.faq-editorial__visual,.journal-card__media,.insight-card__media,.project-card__media,.service-tile__media,.board-card__media,.about-hero__visual').forEach((frame) => {
        gsap.fromTo(
          frame,
          { y: -12 },
          { y: 12, ease: 'none', scrollTrigger: { trigger: frame, start: 'top bottom', end: 'bottom top', scrub: 0.85 } }
        );
      });
    }
  );

  // Safety guard: ensure all reveal targets become visible even if user jumps
  window.setTimeout(() => {
    document.querySelectorAll('.cord-home *, #page-content *, .agency-footer *').forEach((el) => {
      if (getComputedStyle(el).opacity === '0' && el.style.opacity !== '') {
        gsap.set(el, { clearProps: 'opacity,visibility,transform,clipPath' });
      }
    });
  }, 2400);

  ScrollTrigger.refresh();
  window.addEventListener('load', () => ScrollTrigger.refresh(), { once: true });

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
