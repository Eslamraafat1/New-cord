import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import { initSmoothScroll } from './animations/smoothScroll';
import { initHero } from './animations/hero';
import { initScrollAnimations } from './animations/scrollAnimations';
import { initTextAnimations } from './animations/textAnimations';
import { initTextChoreography, initHeadingReveal } from './animations/textChoreography';
import { initStackedScenes } from './animations/stackedScenes';
import { initMicroInteractions } from './animations/microInteractions';
import { initCreativeLayer } from './animations/creativeLayer';
import { initStoryRead } from './animations/storyRead';
import { initPageTransition } from './animations/pageTransition';
import { initKineticHero } from './animations/kineticHero';
import { initManifesto } from './animations/manifesto';
import { initMethodologyScroll } from './animations/methodologyScroll';
import { initLeaders } from './animations/leaders';
import { initOdometer } from './animations/odometer';
import { initAboutPage } from './animations/aboutPage';
import { initNewsroom } from './animations/newsroom';
import { initOrbit } from './animations/orbit';
import { initIdeasDesk } from './animations/ideasDesk';
import { initAskCord } from './animations/askCord';
import { initScrollMeter } from './animations/scrollMeter';
import { initEditorialGrid } from './animations/editorialGrid';
import { initPortfolioDetail } from './animations/portfolioDetail';
import { initTouches } from './animations/touches';
import { initPortfolioLayouts } from './animations/portfolioLayouts';
import { initSiteNav } from './animations/siteNav';
import { initCaseStudy } from './animations/caseStudy';
import { initHeaderSearch } from './animations/headerSearch';
import { initCordForms } from './animations/cordForms';
import { initPolish } from './animations/polish';

gsap.registerPlugin(ScrollTrigger);

export function initializeCordMotion() {
  if (window.__cordMotionInitialized) return;
  window.__cordMotionInitialized = true;
  const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const finePointer = window.matchMedia('(hover: hover) and (pointer: fine)').matches;
  const isMobile = window.matchMedia('(max-width: 768px)').matches;
  const rtl = document.documentElement.dir === 'rtl';
  const sign = rtl ? -1 : 1;

  window.gsap = gsap;
  window.ScrollTrigger = ScrollTrigger;
  window.cordMotion = { gsap, ScrollTrigger, rtl, reduced };
  initPageTransition();
  window.cordLenis = initSmoothScroll({ reduced });
  window.lenis = window.cordLenis;
  initSiteNav({ reduced });
  initHero({ reduced, rtl });
  initStackedScenes({ reduced });
  // The existing scroll engine owns cards, headings and counters. Hallmark's
  // entrances are kept for the remaining details only.
  initScrollAnimations({ reduced, sign });
  initTextAnimations({ reduced, rtl, sign });
  initTextChoreography({ reduced });
  initHeadingReveal({ reduced, rtl });
  initStoryRead({ reduced, rtl });
  initKineticHero({ reduced, rtl });
  initManifesto({ reduced, isMobile });
  initMethodologyScroll({ reduced, rtl });
  initLeaders({ reduced, rtl, finePointer });
  initOdometer({ reduced });
  initAboutPage({ reduced, rtl, isMobile, finePointer });
  initNewsroom({ reduced, rtl, finePointer });
  initAskCord({ reduced, rtl, finePointer });
  initIdeasDesk({ reduced, rtl, finePointer });
  initScrollMeter({ reduced, rtl });
  initEditorialGrid({ reduced });
  initPortfolioLayouts({ reduced, rtl, finePointer });
  initPortfolioDetail({ reduced, rtl, finePointer, isMobile });
  initTouches({ reduced, rtl, finePointer, isMobile });
  initHeaderSearch({ reduced, rtl, finePointer, isMobile });
  initCaseStudy({ reduced, rtl, finePointer, isMobile });
  initCordForms({ reduced, rtl, finePointer, isMobile });
  initPolish({ reduced, rtl, finePointer, isMobile });
  initOrbit({ reduced, rtl, finePointer });
  initMicroInteractions({ reduced, finePointer, rtl, sign });
  initCreativeLayer({ reduced, finePointer });
  if (!reduced) {
    // Homepage ambience (three.js) is fetched only where it is hosted and starts
    // once the page has loaded and the main thread is idle, so it never competes
    // with the first paint. The hero keeps one particle system (the three.js field).
    const showcase = document.querySelector('.home-showcase');
    const atmosphere = document.querySelector('.cord-home :is(.home-services, .home-journal, .home-insights, .home-portfolio)')
      && window.matchMedia('(min-width: 1200px)').matches;
    if (showcase || atmosphere) {
      afterLoadIdle(() => {
        if (showcase) {
          import('./animations/threeHero').then(({ initThreeHero }) => {
            window.cordThreeHero = initThreeHero(showcase, { isMobile });
          }).catch(() => {});
        }
        if (atmosphere) import('./animations/sectionAtmosphere').then(({ initSectionAtmosphere }) => initSectionAtmosphere()).catch(() => {});
      });
    }
    const contactCanvas = document.querySelector('[data-contact-canvas]');
    if (contactCanvas && 'IntersectionObserver' in window) {
      const observer = new IntersectionObserver(([entry]) => {
        if (!entry.isIntersecting) return;
        observer.disconnect();
        import('./animations/contactScene').then(({ initContactScene }) => {
          window.cordContactScene = initContactScene({ isMobile });
        }).catch(() => {});
      }, { rootMargin: '300px 0px' });
      observer.observe(contactCanvas);
    }
  }
  window.cordMotionReady = true;
  // No manual refresh: this module runs before DOMContentLoaded, and
  // ScrollTrigger refreshes every trigger itself on DOMContentLoaded and again
  // on window load, so modules must not add their own load listeners either.
}

// Run once the page has loaded and the main thread is free.
function afterLoadIdle(callback) {
  const idle = () => (window.requestIdleCallback ? window.requestIdleCallback(callback, { timeout: 1500 }) : setTimeout(callback, 200));
  if (document.readyState === 'complete') idle();
  else window.addEventListener('load', idle, { once: true });
}
