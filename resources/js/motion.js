import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import { Flip } from 'gsap/Flip';
import { initSmoothScroll } from './animations/smoothScroll';
import { initHero } from './animations/hero';
import { initScrollAnimations } from './animations/scrollAnimations';
import { initScrollChoreography } from './animations/scrollChoreography';
import { initTextAnimations } from './animations/textAnimations';
import { initMicroInteractions } from './animations/microInteractions';

gsap.registerPlugin(ScrollTrigger, Flip);

export function initializeCordMotion() {
  if (window.__cordMotionInitialized) return;
  window.__cordMotionInitialized = true;

  const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const isMobile = window.matchMedia('(max-width: 768px)').matches;
  const finePointer = window.matchMedia('(hover: hover) and (pointer: fine)').matches;
  const rtl = document.documentElement.dir === 'rtl' || document.documentElement.lang?.startsWith('ar');
  const sign = rtl ? -1 : 1;

  // Expose the exact runtime used by this page so QA and progressive features
  // can verify the imported modules without introducing another script bundle.
  window.gsap = gsap;
  window.ScrollTrigger = ScrollTrigger;
  window.cordMotion = { gsap, ScrollTrigger, rtl, reduced };

  const ctx = gsap.context(() => {
    window.cordLenis = initSmoothScroll({ reduced });
    initHero({ reduced, isMobile, finePointer, sign });
    initScrollAnimations({ reduced, sign });
    initScrollChoreography({ reduced, isMobile, sign });
    initTextAnimations({ reduced, rtl, sign });
    initMicroInteractions({ reduced, finePointer, rtl, sign });
  });

  const threeReady = import('three').then((THREE) => {
    window.THREE = THREE;
    return THREE;
  }).catch(() => null);
  window.cordThreeReady = threeReady;

  const hero = document.querySelector('.home-showcase');
  if (!reduced && hero) {
    Promise.all([threeReady, import('./animations/threeHero.js')])
      .then(([THREE, { initThreeHero }]) => {
        if (THREE) window.cordThreeHero = initThreeHero(hero, { isMobile });
      })
      .catch((error) => {
        // The image and existing hero artwork remain the fallback if WebGL is unavailable.
        console.warn('[Cord Motion] Three.js hero unavailable; using the image fallback.', error);
      });
  }

  const contactCanvas = document.querySelector('[data-contact-canvas]');
  if (!reduced && contactCanvas) {
    const sceneObserver = new IntersectionObserver(([entry]) => {
      if (!entry.isIntersecting) return;
      sceneObserver.disconnect();
      import('./animations/contactScene.js')
        .then(({ initContactScene }) => {
          window.cordContactScene = initContactScene({ isMobile });
        })
        .catch(() => contactCanvas.setAttribute('hidden', 'hidden'));
    }, { rootMargin: '400px 0px' });
    sceneObserver.observe(contactCanvas);
  }

  window.addEventListener('beforeunload', () => ctx.revert(), { once: true });
  window.cordMotionReady = true;
  ScrollTrigger.refresh();
}
