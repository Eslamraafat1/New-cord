import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

export function initStackedScenes({ reduced }) {
  if (reduced) return;
  const media = gsap.matchMedia();
  media.add('(min-width: 320px) and (min-height: 460px)', () => {
    const compact = window.innerWidth < 900;
    const top = compact ? 72 : 104;
    const hosts = [];
    const scenes = [
      ['.home-services .services-bento', '.service-tile', 'services'],
      ['.home-journal .journal-grid', '.journal-card', 'journal'],
      ['.home-insights .insights-track', '.insight-card', 'insights'],
      ['.home-portfolio .project-gallery', '.project-card', 'projects'],
    ];

    scenes.forEach(([selector, cardSelector, name]) => {
      document.querySelectorAll(selector).forEach((host) => {
        const cards = [...host.querySelectorAll(`:scope > ${cardSelector}`)];
        if (cards.length < 2) return;
        hosts.push(host);
        host.classList.add('is-scroll-stack', `is-scroll-stack--${name}`, 'is-pinned-stack');
        cards.forEach((card, index) => card.style.setProperty('--stack-index', index));

        // Keep long cards in document flow so all their content can be read.
        if (host.offsetHeight > window.innerHeight - top - 12) {
          host.classList.remove('is-pinned-stack');
          cards.forEach((card, index) => {
            card.style.setProperty('--stack-top', `${top + Math.min(index, 5) * 4}px`);
            card.style.setProperty('--stack-height', `${card.offsetHeight}px`);
          });
          return;
        }

        gsap.set(cards.slice(1), { y: () => host.offsetHeight + 24 });
        const timeline = gsap.timeline({
          scrollTrigger: {
            trigger: host, start: `top ${top}px`,
            end: () => `+=${Math.max(360, window.innerHeight * 0.8) * (cards.length - 1)}`,
            pin: true, scrub: 0.65, anticipatePin: 1, invalidateOnRefresh: true,
          },
        });
        cards.slice(1).forEach((card, index) => {
          timeline.to(cards[index], { scale: 0.94, transformOrigin: '50% 0%', duration: 1, ease: 'none' }, index)
            .to(card, { y: 0, duration: 1, ease: 'none' }, index);
        });
      });
    });

    return () => hosts.forEach((host) => {
      host.classList.remove('is-scroll-stack', 'is-pinned-stack', ...[...host.classList].filter((name) => name.startsWith('is-scroll-stack--')));
      [...host.children].forEach((card) => {
        ['--stack-index', '--stack-top', '--stack-height'].forEach((property) => card.style.removeProperty(property));
      });
    });
  });
  return media;
}
