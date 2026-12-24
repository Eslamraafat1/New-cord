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

  initMarqueeBoost(lenis);

  return lenis;
}

// Client logo rows speed up with the scroll velocity, then ease back to their idle
// drift. The running CSS animations are sped up through the Web Animations API
// (playbackRate keeps the current position); rewriting animation-duration mid-run
// would recompute the progress and make the track jump.
function initMarqueeBoost(lenis) {
  const marquees = [...document.querySelectorAll('.logo-marquee')];
  if (!marquees.length || typeof Element.prototype.getAnimations !== 'function') return;

  let visible = 0;
  if ('IntersectionObserver' in window) {
    const io = new IntersectionObserver((entries) => {
      entries.forEach((entry) => { visible += entry.isIntersecting ? 1 : -1; });
      visible = Math.max(0, visible);
    });
    marquees.forEach((marquee) => io.observe(marquee));
  } else {
    visible = marquees.length;
  }

  const animations = () => marquees.flatMap((marquee) => {
    const track = marquee.querySelector('.logo-marquee__track');
    return track ? track.getAnimations() : [];
  });

  let rate = 1;
  let target = 1;
  let raf = 0;
  let idle = 0;
  const step = () => {
    raf = 0;
    rate += (target - rate) * 0.12;
    if (Math.abs(target - rate) < 0.02) rate = target;
    animations().forEach((animation) => { animation.playbackRate = rate; });
    if (rate !== target) raf = requestAnimationFrame(step);
  };

  lenis.on('scroll', ({ velocity }) => {
    if (!visible) return;
    target = Math.min(3.2, 1 + Math.abs(velocity || 0) * 0.08);
    clearTimeout(idle);
    idle = setTimeout(() => {
      target = 1;
      if (!raf) raf = requestAnimationFrame(step);
    }, 240);
    if (!raf) raf = requestAnimationFrame(step);
  });
}
