import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

// Keep text nodes intact so headings wrap naturally in both languages.
export function initTextAnimations({ reduced, sign }) {
  if (reduced) return;

  document.querySelectorAll('#page-content h1, #page-content h2, #page-content h3, .agency-footer h2, .agency-footer h3').forEach((heading) => {
    if (!heading.textContent.trim() || heading.closest('.home-showcase, .home-newsroom, .home-ideas, .home-orbit, .home-askcord, .pf-card, .section-heading, .story-heading, .story-read, .cs-hero, .cs-content, .editorial-hero, .journal-card, .insight-card, .editorial-card, .case-feature-card') || heading.querySelector('input, button, svg, canvas, video')) return;
    gsap.from(heading, {
      y: 18,
      autoAlpha: 0.8,
      duration: 0.65,
      ease: 'power2.out',
      immediateRender: false,
      clearProps: 'transform,opacity,visibility',
      scrollTrigger: { trigger: heading, start: 'top 90%', once: true },
    });
  });

  document.querySelectorAll('.eyebrow, .editorial-hero__eyebrow, .hero-kicker').forEach((badge) => {
    if (badge.closest('.home-showcase, .section-heading, .story-heading, .editorial-hero')) return;
    gsap.from(badge, {
      x: sign * 12,
      autoAlpha: 0.8,
      duration: 0.5,
      ease: 'power2.out',
      immediateRender: false,
      clearProps: 'transform,opacity,visibility',
      scrollTrigger: { trigger: badge, start: 'top 92%', once: true },
    });
  });

  document.querySelectorAll('.section-heading h2 em, .story-heading h2 em, .editorial-hero h1 em').forEach((em) => {
    em.classList.add('motion-highlight');
    gsap.fromTo(em, { '--motion-underline': 0 }, {
      '--motion-underline': 1,
      duration: 0.75,
      ease: 'power3.out',
      scrollTrigger: { trigger: em, start: 'top 88%', once: true },
    });
  });
}
