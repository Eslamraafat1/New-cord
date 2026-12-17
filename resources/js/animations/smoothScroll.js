import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import Lenis from 'lenis';

gsap.registerPlugin(ScrollTrigger);

/**
 * Initialize Lenis smooth inertial scrolling synchronized with GSAP's ticker
 * and ScrollTrigger, plus velocity-reactive marquee speed control.
 */
export function initSmoothScroll({ reduced }) {
  if (reduced) return null;

  const lenis = new Lenis({
    duration: 1.15,
    easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
    smoothWheel: true,
    anchors: { offset: -100 },
  });

  lenis.on('scroll', ScrollTrigger.update);
  gsap.ticker.add((time) => lenis.raf(time * 1000));
  gsap.ticker.lagSmoothing(0);

  const logoTrack = document.querySelector('.logo-marquee__track');
  if (logoTrack) {
    let marqueeTimer = null;
    lenis.on('scroll', ({ velocity }) => {
      const speedBoost = Math.min(3.2, 1 + Math.abs(velocity) * 0.08);
      logoTrack.style.animationDuration = `${(35 / speedBoost).toFixed(2)}s`;
      clearTimeout(marqueeTimer);
      marqueeTimer = setTimeout(() => {
        logoTrack.style.animationDuration = '35s';
      }, 240);
    });
  }

  return lenis;
}
