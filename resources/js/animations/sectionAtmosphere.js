import * as THREE from './three-lite';

window.THREE = window.THREE || THREE;

// Small, independent wire sculptures sit in the section margins. Rendering
// pauses outside the viewport and the page remains complete without WebGL.
export function initSectionAtmosphere() {
  if (!('IntersectionObserver' in window) || !window.matchMedia('(min-width: 1200px)').matches) return;
  const sections = [...document.querySelectorAll('.home-services, .home-journal, .home-insights, .home-portfolio')];
  if (!sections.length) return;
  const shapes = [
    () => new THREE.IcosahedronGeometry(0.85, 1),
    () => new THREE.TorusKnotGeometry(0.56, 0.15, 72, 6),
    () => new THREE.OctahedronGeometry(0.92, 2),
    () => new THREE.TorusGeometry(0.73, 0.18, 8, 48),
  ];
  const scenes = new Map();
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(({ target, isIntersecting }) => {
      let state = scenes.get(target);
      if (!state && isIntersecting) {
        const index = sections.indexOf(target);
        const canvas = document.createElement('canvas');
        canvas.className = 'section-sculpture';
        canvas.setAttribute('aria-hidden', 'true');
        let renderer;
        try {
          renderer = new THREE.WebGLRenderer({ canvas, alpha: true, antialias: true, powerPreference: 'low-power' });
        } catch { observer.unobserve(target); return; }
        const scene = new THREE.Scene();
        const camera = new THREE.PerspectiveCamera(38, 1, 0.1, 20);
        camera.position.z = 3.8;
        const geometry = shapes[index % shapes.length]();
        const material = new THREE.MeshBasicMaterial({ color: 0xc3622a, wireframe: true, transparent: true, opacity: 0.65 });
        const mesh = new THREE.Mesh(geometry, material);
        scene.add(mesh);
        renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 1.5));
        renderer.setSize(180, 180, false);
        target.appendChild(canvas);
        state = { renderer, scene, camera, geometry, material, mesh, canvas, frame: 0, active: false };
        scenes.set(target, state);
        target.addEventListener('pointermove', (event) => {
          const rect = target.getBoundingClientRect();
          state.pointer = (event.clientX - rect.left) / Math.max(rect.width, 1) - 0.5;
        }, { passive: true });
      }
      if (!state) return;
      state.active = isIntersecting;
      cancelAnimationFrame(state.frame);
      if (!isIntersecting) return;
      let previous = 0;
      const render = (time) => {
        if (!state.active) return;
        state.frame = requestAnimationFrame(render);
        if (document.hidden || time - previous < 32) return;
        previous = time;
        const rect = target.getBoundingClientRect();
        const depth = Math.max(-1, Math.min(1, rect.top / window.innerHeight));
        state.mesh.rotation.x += 0.002;
        state.mesh.rotation.y += (0.003 + (state.pointer || 0) * 0.012);
        state.mesh.rotation.z = depth * 0.45;
        state.renderer.render(state.scene, state.camera);
      };
      state.frame = requestAnimationFrame(render);
    });
  }, { rootMargin: '120px 0px' });
  sections.forEach((section) => observer.observe(section));
  // A page kept in the back/forward cache comes back as is, so only tear down on discard.
  window.addEventListener('pagehide', (event) => {
    if (event.persisted) return;
    observer.disconnect();
    scenes.forEach(({ frame, renderer, geometry, material, canvas }) => {
      cancelAnimationFrame(frame);
      geometry.dispose();
      material.dispose();
      renderer.dispose();
      canvas.remove();
    });
  }, { once: true });
}
