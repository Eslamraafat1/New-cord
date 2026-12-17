import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

/** Scroll-scrubbed depth treatments that complement the page's entrance reveals. */
export function initScrollChoreography({ reduced, isMobile, sign }) {
  if (reduced) return;

  const media = gsap.matchMedia();
  media.add('(min-width: 1025px)', () => {
    // The About page's trend timeline is a true vertical sequence, so it can
    // stack without collapsing the existing service or portfolio grids.
    document.querySelectorAll('.about-trends-timeline').forEach((timeline) => {
      const cards = [...timeline.querySelectorAll('.about-trend-node')];
      if (cards.length < 2) return;
      timeline.classList.add('has-motion-stack');

      cards.forEach((card, index) => {
        card.classList.add('motion-stack-card');
        card.style.setProperty('--motion-stack-index', String(index));
        card.style.setProperty('--motion-stack-top', `${116 + index * 12}px`);
        card.style.setProperty('--motion-stack-z', String(cards.length - index));
        if (index === cards.length - 1) return;
        gsap.to(card, {
          scale: 0.94,
          opacity: 0.65,
          transformOrigin: '50% 0%',
          ease: 'none',
          scrollTrigger: {
            trigger: cards[index + 1],
            start: 'top 68%',
            end: 'top 24%',
            scrub: true,
            invalidateOnRefresh: true,
          },
        });
      });
    });

    // A restrained depth pass across image-led cards; the wrapper's existing
    // reveal animation remains in charge of opacity and entrance timing.
    gsap.utils.toArray(
      '.portfolio_area_two .product-grid img,.portfolio_area_two .portfolio-item img,.board-card__media img,.case-feature-card__image img'
    ).forEach((image) => {
      gsap.fromTo(image, { yPercent: -7, scale: 1.06 }, {
        yPercent: 7,
        scale: 1.14,
        ease: 'none',
        scrollTrigger: {
          trigger: image.closest('.product-grid,.portfolio-item,.board-card,.case-feature-card') || image,
          start: 'top bottom',
          end: 'bottom top',
          scrub: 1,
          invalidateOnRefresh: true,
        },
      });
    });
  });

  // Compact screens keep the editorial rhythm, while reducing the travel so
  // cards never collide with sticky browser chrome or the floating chat button.
  if (isMobile) {
    gsap.utils.toArray('.services-bento .service-tile,.journal-grid .journal-card,.project-gallery .project-card')
      .forEach((card, index) => {
        gsap.fromTo(card, { y: 26, rotateZ: index % 2 ? -0.5 * sign : 0.5 * sign }, {
          y: 0,
          rotateZ: 0,
          ease: 'none',
          scrollTrigger: { trigger: card, start: 'top bottom', end: 'top 62%', scrub: 0.7 },
        });
      });
  }

  window.addEventListener('load', () => ScrollTrigger.refresh(), { once: true });
  return media;
}
