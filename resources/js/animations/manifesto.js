import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

// Wrap each word (split on whitespace only, so Arabic letters stay joined) in
// a span, keeping inline parents such as <em> intact.
export function splitWords(root) {
  const walker = document.createTreeWalker(root, NodeFilter.SHOW_TEXT);
  const nodes = [];
  while (walker.nextNode()) nodes.push(walker.currentNode);
  nodes.forEach((node) => {
    const parts = node.textContent.split(/(\s+)/);
    const frag = document.createDocumentFragment();
    parts.forEach((part) => {
      if (!part) return;
      if (/^\s+$/.test(part)) { frag.appendChild(document.createTextNode(part)); return; }
      const span = document.createElement('span');
      span.className = 'mf-word';
      span.textContent = part;
      frag.appendChild(span);
    });
    node.replaceWith(frag);
  });
  return [...root.querySelectorAll('.mf-word')];
}

function globe(section, stage, isMobile) {
  if (isMobile || !('IntersectionObserver' in window)) return null;
  const state = { progress: 0 };
  // three.js is fetched only after the page has loaded, once the section is
  // about to scroll in, so it never competes with the hero's critical assets.
  const watch = () => {
    const nearby = new IntersectionObserver(([entry]) => {
      if (!entry.isIntersecting) return;
      nearby.disconnect();
      mountGlobe(section, stage, state);
    }, { rootMargin: '100% 0px' });
    nearby.observe(section);
  };
  if (document.readyState === 'complete') watch();
  else window.addEventListener('load', watch, { once: true });
  return state;
}

function mountGlobe(section, stage, state) {
  import('./three-lite').then((THREE) => {
    const canvas = document.createElement('canvas');
    canvas.className = 'home-manifesto__globe';
    canvas.setAttribute('aria-hidden', 'true');
    let renderer;
    try { renderer = new THREE.WebGLRenderer({ canvas, alpha: true, antialias: true, powerPreference: 'low-power' }); } catch { return; }
    const size = Math.min(900, Math.round(window.innerWidth * 0.62));
    renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 1.5));
    renderer.setSize(size, size, false);
    const scene = new THREE.Scene();
    const camera = new THREE.PerspectiveCamera(34, 1, 0.1, 20);
    camera.position.z = 4.4;
    const geometry = new THREE.SphereGeometry(1.25, 36, 24);
    const group = new THREE.Group();
    group.add(new THREE.Mesh(geometry, new THREE.MeshBasicMaterial({ color: 0x1d5a7a, wireframe: true, transparent: true, opacity: 0.35 })));
    group.add(new THREE.Points(geometry, new THREE.PointsMaterial({ color: 0xc3622a, size: 0.025, transparent: true, opacity: 0.85 })));
    group.rotation.x = 0.35;
    scene.add(group);
    stage.prepend(canvas);
    let active = false;
    let frame = 0;
    const render = () => {
      if (!active) return;
      frame = requestAnimationFrame(render);
      if (document.hidden) return;
      group.rotation.y += 0.0025 + state.progress * 0.01;
      group.scale.setScalar(0.85 + state.progress * 0.45);
      renderer.render(scene, camera);
    };
    new IntersectionObserver(([entry]) => {
      active = entry.isIntersecting;
      cancelAnimationFrame(frame);
      if (active) frame = requestAnimationFrame(render);
    }).observe(section);
    // A page kept in the back/forward cache comes back as is, so only tear down on discard.
    window.addEventListener('pagehide', (event) => { if (!event.persisted) { cancelAnimationFrame(frame); geometry.dispose(); renderer.dispose(); } });
  }).catch(() => {});
}

export function initManifesto({ reduced, isMobile }) {
  const section = document.querySelector('[data-manifesto]');
  if (!section) return;
  const stage = section.querySelector('.home-manifesto__stage');
  const text = section.querySelector('.home-manifesto__text');
  const words = splitWords(text);
  if (reduced) { section.classList.add('is-static'); return; }

  const globeState = globe(section, stage, isMobile);
  const keys = text.querySelectorAll('em .mf-word');
  gsap.set(words, { opacity: 0.12 });
  gsap.set(keys, { yPercent: 30 });

  const tl = gsap.timeline({
    scrollTrigger: {
      trigger: section,
      start: 'top top',
      end: isMobile ? '+=120%' : '+=170%',
      pin: stage,
      scrub: 0.6,
      anticipatePin: 1,
      refreshPriority: 10,
      onUpdate: (self) => { if (globeState) globeState.progress = self.progress; },
    },
  });
  words.forEach((word, i) => {
    const at = i * 0.08;
    tl.to(word, { opacity: 1, ease: 'none', duration: 0.4 }, at);
    if (word.closest('em')) tl.to(word, { yPercent: 0, color: '#e07a3d', ease: 'power2.out', duration: 0.4 }, at);
  });
  tl.fromTo(section.querySelector('.home-manifesto__meter span'), { scaleX: 0 }, { scaleX: 1, ease: 'none', duration: tl.duration() }, 0);
}
