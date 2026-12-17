import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import SplitType from 'split-type';
import { tsParticles } from '@tsparticles/engine';
import { loadSlim } from '@tsparticles/slim';

gsap.registerPlugin(ScrollTrigger);

/**
 * Initialize Hero interactive particles, slide timeline choreography,
 * 3D deck fan-out, and scroll-linked parallax.
 */
export function initHero({ reduced, isMobile, finePointer, sign }) {
  if (reduced) return;

  // Interactive tsParticles Constellation
  (async function initParticles() {
    try {
      await loadSlim(tsParticles);
      const targets = [
        { selector: '.home-showcase', id: 'cord-particles-hero', count: isMobile ? 22 : 46, opacity: 0.48 },
        { selector: '.editorial-hero', id: 'cord-particles-editorial', count: isMobile ? 16 : 32, opacity: 0.42 },
        { selector: '.agency-footer', id: 'cord-particles-footer', count: isMobile ? 14 : 26, opacity: 0.3 },
      ];

      for (const cfg of targets) {
        const host = document.querySelector(cfg.selector);
        if (!host || document.getElementById(cfg.id)) continue;
        const layer = document.createElement('div');
        layer.id = cfg.id;
        layer.className = 'cord-particles-layer';
        layer.setAttribute('aria-hidden', 'true');
        host.prepend(layer);

        await tsParticles.load({
          id: cfg.id,
          options: {
            fullScreen: { enable: false },
            fpsLimit: 60,
            detectRetina: true,
            particles: {
              number: { value: cfg.count, density: { enable: true, area: 900 } },
              color: { value: ['#ffffff', '#c3622a', '#ffb584'] },
              shape: { type: 'circle' },
              opacity: { value: { min: 0.18, max: cfg.opacity } },
              size: { value: { min: 1, max: 3.2 } },
              links: { enable: true, distance: 140, color: '#c3622a', opacity: 0.24, width: 1 },
              move: { enable: true, speed: 0.85, random: true, outModes: { default: 'bounce' } },
            },
            interactivity: {
              detectsOn: 'window',
              events: {
                onHover: { enable: finePointer, mode: 'grab' },
                resize: { enable: true },
              },
              modes: { grab: { distance: 165, links: { opacity: 0.55 } } },
            },
          },
        });
      }
    } catch {
      // Graceful fallback
    }
  })();

  // Hero Owl Slide Timeline & 3D Deck Reveal
  const hero = document.querySelector('.owl-home');
  const animateSlide = () => {
    const active = hero?.querySelector('.owl-item.active .hero-slide__copy');
    const activeDeck = hero?.querySelector('.owl-item.active .hero-slide__deck');
    if (!active) return;

    const tl = gsap.timeline({ defaults: { overwrite: true } });
    const parts = active.querySelectorAll('.hero-kicker,.hero-slide__title,.hero-slide__description,.hero-slide__button');
    tl.fromTo(
      parts,
      { autoAlpha: 0, y: 44, x: sign * 36, clipPath: 'inset(0 0 100% 0)' },
      {
        autoAlpha: 1,
        y: 0,
        x: 0,
        clipPath: 'inset(0 0 0% 0)',
        duration: 0.9,
        stagger: 0.1,
        ease: 'power4.out',
        clearProps: 'clipPath,transform',
      }
    );

    if (activeDeck) {
      tl.fromTo(
        activeDeck,
        { autoAlpha: 0, x: -sign * 42, scale: 0.9, rotateY: sign * 12 },
        { autoAlpha: 1, x: 0, scale: 1, rotateY: 0, duration: 1.0, ease: 'power3.out', clearProps: 'transform' },
        '-=0.75'
      );
    }

    const bar = document.querySelector('.hero-progress span');
    if (bar) gsap.fromTo(bar, { width: '0%' }, { width: '100%', duration: 7, ease: 'none', overwrite: true });
  };

  if (hero) {
    new MutationObserver(animateSlide).observe(hero, { subtree: true, attributes: true, attributeFilter: ['class'] });
    window.addEventListener('load', animateSlide, { once: true });
    window.setTimeout(animateSlide, 220);

    hero.addEventListener('click', (e) => {
      if (e.target.closest('[data-hero-next]') && window.jQuery) {
        window.jQuery(hero).trigger('next.owl.carousel');
      }
    });
  }

  // Hero Scroll Parallax
  const heroSection = document.querySelector('.home-showcase');
  if (heroSection) {
    gsap.to(heroSection.querySelectorAll('.hero-slide__image'), {
      yPercent: -9,
      scale: 1.14,
      ease: 'none',
      scrollTrigger: { trigger: heroSection, start: 'top top', end: 'bottom top', scrub: 1 },
    });
    gsap.to(heroSection.querySelectorAll('.hero-slide__copy'), {
      y: -48,
      autoAlpha: 0.25,
      ease: 'none',
      scrollTrigger: { trigger: heroSection, start: 'top top', end: 'bottom top', scrub: 1 },
    });
  }

  // Editorial Kinetic Headings (Arabic-Safe Word Splitting)
  const kineticHeadings = document.querySelectorAll(
    '.editorial-hero h1,.story-heading h2,.section-heading h2,.case-gallery__intro span,.agency-footer__lead h2,.top-banner h1,.breadcrumb_area_two h1,.section_title h2,.packages-title h2,.overview-title h2,.about-overview-stage h2,.about-trends-stage h2,.single-blog-title,.case-study-title,.page-title h1'
  );
  kineticHeadings.forEach((heading) => {
    if (heading.dataset.kineticSplit) return;
    const label = heading.textContent.trim();
    if (!label) return;
    heading.dataset.kineticSplit = 'true';
    heading.setAttribute('aria-label', label);

    try {
      const split = new SplitType(heading, { types: 'lines, words', tagName: 'span' });
      if (split.words?.length) {
        split.words.forEach((wordEl) => {
          wordEl.classList.add('motion-word');
          const mask = document.createElement('span');
          mask.className = 'motion-word-mask';
          mask.setAttribute('aria-hidden', 'true');
          wordEl.parentNode.insertBefore(mask, wordEl);
          mask.appendChild(wordEl);
        });
        gsap.fromTo(
          split.words,
          { yPercent: 115, rotateX: -28, autoAlpha: 0 },
          {
            yPercent: 0,
            rotateX: 0,
            autoAlpha: 1,
            duration: 0.85,
            stagger: 0.045,
            ease: 'power4.out',
            clearProps: 'transform,opacity,visibility',
            scrollTrigger: { trigger: heading, start: 'top 88%', once: true },
          }
        );
      }
    } catch {
      // Fallback if SplitType skips empty node
    }
  });
}
