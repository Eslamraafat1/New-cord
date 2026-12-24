import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

// Turns every inner-page hero into a kinetic stage: an outlined title marquee
// behind the copy, a pointer spotlight, a scroll bar whose hairline fills as the
// hero scrolls away, a WebGL wire sculpture (desktop) and a scroll exit.
const HERO_SELECTOR = '.editorial-hero, .careers-hero, .studio-contact__header';

// Bottom bar: a hairline with a centred scroll cue. The live clocks already sit
// in the header strip, and the centre stays clear of the corner widgets
// (chat bottom-left, assistant bottom-right) in both languages.
function scrollBar(hero, rtl) {
  const bar = document.createElement('div');
  bar.className = 'kh-bar';
  bar.setAttribute('aria-hidden', 'true');
  const fill = document.createElement('span');
  fill.className = 'kh-bar__fill';
  const cue = document.createElement('span');
  cue.className = 'kh-bar__cue';
  cue.textContent = rtl ? 'مرّر للأسفل' : 'SCROLL';
  const arrow = document.createElement('em');
  arrow.textContent = '↓';
  cue.appendChild(arrow);
  bar.append(fill, cue);
  hero.appendChild(bar);
  return bar;
}

// Built with text nodes: page titles come from the dashboard and must never be parsed as HTML.
function ghostMarquee(hero, title) {
  const text = title.textContent.replace(/\s+/g, ' ').trim();
  if (!text) return null;
  const ghost = document.createElement('div');
  ghost.className = 'kh-ghost';
  ghost.setAttribute('aria-hidden', 'true');
  const track = document.createElement('div');
  track.className = 'kh-ghost__track';
  for (let n = 0; n < 2; n += 1) {
    const chunk = document.createElement('span');
    for (let k = 0; k < 2; k += 1) {
      const star = document.createElement('i');
      star.textContent = '✦';
      chunk.append(document.createTextNode(text), star);
    }
    track.appendChild(chunk);
  }
  ghost.appendChild(track);
  hero.prepend(ghost);
  return ghost;
}

function spotlight(hero) {
  const glow = document.createElement('div');
  glow.className = 'kh-spot';
  glow.setAttribute('aria-hidden', 'true');
  hero.prepend(glow);
  const xTo = gsap.quickTo(glow, 'x', { duration: 0.9, ease: 'power3' });
  const yTo = gsap.quickTo(glow, 'y', { duration: 0.9, ease: 'power3' });
  hero.addEventListener('pointermove', (event) => {
    const rect = hero.getBoundingClientRect();
    xTo(event.clientX - rect.left);
    yTo(event.clientY - rect.top);
  }, { passive: true });
  gsap.set(glow, { x: hero.clientWidth * 0.7, y: hero.clientHeight * 0.4, xPercent: -50, yPercent: -50 });
}

// The sculpture lives only while the viewport is at least 1000px wide: rotating
// a tablet or narrowing the window removes it (frame, renderer, listeners and
// canvas), and widening again brings it back.
function sculpture(hero) {
  if (!('IntersectionObserver' in window)) return;
  gsap.matchMedia().add('(min-width: 1000px)', () => {
    let teardown = null;
    let cancelled = false;
    const mount = () => {
      if (cancelled) return;
      mountSculpture(hero).then((dispose) => {
        if (cancelled) dispose?.();
        else teardown = dispose;
      });
    };
    // three.js waits until the page has loaded instead of competing with its
    // critical images and fonts.
    if (document.readyState === 'complete') mount();
    else window.addEventListener('load', mount, { once: true });
    return () => {
      cancelled = true;
      window.removeEventListener('load', mount);
      teardown?.();
      teardown = null;
    };
  });
}

function mountSculpture(hero) {
  return import('./three-lite').then((THREE) => {
    const canvas = document.createElement('canvas');
    canvas.className = 'kh-sculpture';
    canvas.setAttribute('aria-hidden', 'true');
    let renderer;
    try {
      renderer = new THREE.WebGLRenderer({ canvas, alpha: true, antialias: true, powerPreference: 'low-power' });
    } catch { return null; }
    const size = Math.min(520, Math.round(window.innerWidth * 0.34));
    renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 1.5));
    renderer.setSize(size, size, false);
    const scene = new THREE.Scene();
    const camera = new THREE.PerspectiveCamera(36, 1, 0.1, 20);
    camera.position.z = 4.2;
    const shapes = [
      () => new THREE.TorusKnotGeometry(0.78, 0.22, 140, 12),
      () => new THREE.IcosahedronGeometry(1.15, 1),
      () => new THREE.TorusGeometry(0.95, 0.3, 14, 70),
      () => new THREE.OctahedronGeometry(1.2, 1),
    ];
    const seed = [...window.location.pathname].reduce((sum, c) => sum + c.charCodeAt(0), 0);
    const geometry = shapes[seed % shapes.length]();
    const group = new THREE.Group();
    const wireMaterial = new THREE.MeshBasicMaterial({ color: 0xc3622a, wireframe: true, transparent: true, opacity: 0.55 });
    const dotMaterial = new THREE.PointsMaterial({ color: 0xf0ae80, size: 0.03, transparent: true, opacity: 0.9 });
    group.add(new THREE.Mesh(geometry, wireMaterial), new THREE.Points(geometry, dotMaterial));
    scene.add(group);
    hero.appendChild(canvas);

    const pointer = { x: 0, y: 0 };
    const onPointerMove = (event) => {
      const rect = hero.getBoundingClientRect();
      pointer.x = (event.clientX - rect.left) / rect.width - 0.5;
      pointer.y = (event.clientY - rect.top) / rect.height - 0.5;
    };
    hero.addEventListener('pointermove', onPointerMove, { passive: true });

    let visible = false;
    let running = false;
    let frame = 0;
    let scroll = 0;
    const trigger = ScrollTrigger.create({ trigger: hero, start: 'top top', end: 'bottom top', onUpdate: (self) => { scroll = self.progress; } });
    const render = () => {
      frame = requestAnimationFrame(render);
      group.rotation.y += 0.0035 + pointer.x * 0.01;
      group.rotation.x += (pointer.y * 0.6 - group.rotation.x) * 0.04;
      group.rotation.z = scroll * 1.6;
      group.scale.setScalar(1 + scroll * 0.35);
      renderer.render(scene, camera);
    };
    // Frames are scheduled only while the hero is on screen and the tab is visible.
    const update = () => {
      const shouldRun = visible && !document.hidden;
      if (shouldRun === running) return;
      running = shouldRun;
      cancelAnimationFrame(frame);
      if (running) frame = requestAnimationFrame(render);
    };
    const observer = new IntersectionObserver(([entry]) => { visible = entry.isIntersecting; update(); });
    observer.observe(hero);
    document.addEventListener('visibilitychange', update);
    const intro = gsap.fromTo(canvas, { autoAlpha: 0, scale: 0.6, rotate: -25 }, { autoAlpha: 1, scale: 1, rotate: 0, duration: 1.6, ease: 'expo.out', delay: 0.3 });

    let disposed = false;
    const dispose = () => {
      if (disposed) return;
      disposed = true;
      running = false;
      cancelAnimationFrame(frame);
      observer.disconnect();
      document.removeEventListener('visibilitychange', update);
      hero.removeEventListener('pointermove', onPointerMove);
      window.removeEventListener('pagehide', onPageHide);
      trigger.kill();
      intro.kill();
      geometry.dispose();
      wireMaterial.dispose();
      dotMaterial.dispose();
      renderer.dispose();
      canvas.remove();
    };
    // A page kept in the back/forward cache comes back as is, so only tear down on discard.
    const onPageHide = (event) => { if (!event.persisted) dispose(); };
    window.addEventListener('pagehide', onPageHide);
    return dispose;
  }).catch(() => null);
}

export function initKineticHero({ reduced, rtl }) {
  const footer = document.querySelector('.agency-footer');
  if (footer && !reduced && !footer.querySelector('.kh-ghost')) {
    const ghost = ghostMarquee(footer, { textContent: rtl ? 'كورد ديجيتال' : 'CORD DIGITAL' });
    if (ghost) {
      ghost.classList.add('kh-ghost--footer');
      gsap.fromTo(ghost, { xPercent: rtl ? -8 : 8 }, {
        xPercent: rtl ? 8 : -8, ease: 'none',
        scrollTrigger: { trigger: footer, start: 'top bottom', end: 'bottom bottom', scrub: true },
      });
    }
  }

  document.querySelectorAll(HERO_SELECTOR).forEach((hero) => {
    if (hero.dataset.kinetic) return;
    hero.dataset.kinetic = '1';
    hero.classList.add('kh');
    const title = hero.querySelector('h1');
    const bar = scrollBar(hero, rtl);
    if (reduced) return;
    const ghost = title ? ghostMarquee(hero, title) : null;
    spotlight(hero);
    sculpture(hero);

    const inner = hero.querySelector('.editorial-hero__inner') || hero;
    const exit = gsap.timeline({ scrollTrigger: { trigger: hero, start: 'top top', end: 'bottom top', scrub: true } });
    exit.to(inner === hero ? hero.querySelectorAll(':scope > h1, :scope > p, :scope > .careers-hero__eyebrow') : inner, { yPercent: -18, autoAlpha: 0.25, ease: 'none' }, 0);
    if (ghost) exit.to(ghost, { xPercent: rtl ? 12 : -12, yPercent: 30, ease: 'none' }, 0);
    exit.fromTo(bar.querySelector('.kh-bar__fill'), { scaleX: 0 }, { scaleX: 1, ease: 'none' }, 0);

    gsap.fromTo(bar, { yPercent: 100, autoAlpha: 0 }, { yPercent: 0, autoAlpha: 1, duration: 1, ease: 'expo.out', delay: 0.6 });
  });
}
