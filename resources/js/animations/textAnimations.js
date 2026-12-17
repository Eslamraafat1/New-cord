import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import SplitType from 'split-type';

gsap.registerPlugin(ScrollTrigger);

/** Arabic-safe line/word typography and scroll-linked reading highlights. */
export function initTextAnimations({ reduced, rtl, sign }) {
  if (reduced) return;

  const headingSelector = [
    '#page-content h1:not(.hero-slide__title):not([data-kinetic-split]),#page-content h2:not([data-kinetic-split]),#page-content h3:not([data-kinetic-split])',
    '.agency-footer h2:not([data-kinetic-split]),.agency-footer h3:not([data-kinetic-split])',
  ].join(',');

  document.querySelectorAll(headingSelector).forEach((heading) => {
    if (heading.dataset.motionTextReady) return;
    const label = heading.textContent.trim();
    if (!label || heading.querySelector('input,button,svg,canvas,video')) return;
    heading.dataset.motionTextReady = 'true';
    heading.setAttribute('aria-label', label);

    try {
      // Never split Arabic into characters: words remain joined and readable.
      const split = new SplitType(heading, { types: 'lines, words', tagName: 'span' });
      split.words?.forEach((word) => word.classList.add('motion-word'));
      if (!split.words?.length) return;

      gsap.fromTo(split.words, {
        yPercent: 105,
        rotateZ: 2 * sign,
        autoAlpha: 0.2,
      }, {
        yPercent: 0,
        rotateZ: 0,
        autoAlpha: 1,
        duration: 0.86,
        stagger: rtl ? 0.035 : 0.045,
        ease: 'power4.out',
        clearProps: 'transform,opacity,visibility',
        scrollTrigger: { trigger: heading, start: 'top 88%', once: true, invalidateOnRefresh: true },
      });
    } catch {
      heading.removeAttribute('data-motion-text-ready');
    }
  });

  // A progressive reading highlight on short editorial paragraphs. Limit the
  // count to avoid wrapping long legal/article text and preserve rich links.
  const readingSelector = [
    '.story-card .story-copy p',
    '.about-trend-node__copy p',
    '.about-overview-stage .deck-panel__body p',
    '.method-stage p',
    '.case-study-content > p',
    '.editorial-hero__inner > p',
  ].join(',');

  document.querySelectorAll(readingSelector).forEach((paragraph) => {
    if (paragraph.dataset.readingHighlight || paragraph.querySelector('a,strong,em')) return;
    if (paragraph.textContent.trim().length > 420) return;
    paragraph.dataset.readingHighlight = 'true';
    try {
      const split = new SplitType(paragraph, { types: 'words', tagName: 'span' });
      if (!split.words?.length) return;
      split.words.forEach((word) => word.classList.add('reading-word'));
      gsap.fromTo(split.words, { opacity: 0.34 }, {
        opacity: 1,
        ease: 'none',
        stagger: { each: 0.06 },
        scrollTrigger: {
          trigger: paragraph,
          start: 'top 82%',
          end: 'bottom 48%',
          scrub: true,
          invalidateOnRefresh: true,
        },
      });
    } catch {
      paragraph.removeAttribute('data-reading-highlight');
    }
  });

  document.querySelectorAll('.eyebrow,.editorial-hero__eyebrow,.hero-kicker').forEach((badge) => {
    if (badge.dataset.motionBadgeReady) return;
    badge.dataset.motionBadgeReady = 'true';
    gsap.fromTo(badge, { x: sign * 18, autoAlpha: 0 }, {
      x: 0,
      autoAlpha: 1,
      duration: 0.6,
      ease: 'power3.out',
      clearProps: 'transform,opacity,visibility',
      scrollTrigger: { trigger: badge, start: 'top 92%', once: true },
    });
  });

  // Draw key underlines with the existing brand copper, without touching copy.
  document.querySelectorAll('.section-heading h2 em,.story-heading h2 em,.editorial-hero h1 em').forEach((em) => {
    em.classList.add('motion-highlight');
    gsap.fromTo(em, { '--motion-underline': 0 }, {
      '--motion-underline': 1,
      duration: 0.75,
      ease: 'power3.out',
      scrollTrigger: { trigger: em, start: 'top 88%', once: true },
    });
  });

}
