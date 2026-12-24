import * as THREE from './three-lite';

/** Lightweight, visibility-aware Three.js wirefield for the real hero image. */
export function initThreeHero(host, { isMobile = false } = {}) {
  if (!host || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return null;

  const layer = document.createElement('div');
  layer.className = 'three-hero-layer';
  layer.dataset.threeHero = '';
  layer.setAttribute('aria-hidden', 'true');
  const canvas = document.createElement('canvas');
  canvas.setAttribute('aria-hidden', 'true');
  const context = canvas.getContext('webgl2', { alpha: true, antialias: false, powerPreference: 'low-power' })
    || canvas.getContext('webgl', { alpha: true, antialias: false, powerPreference: 'low-power' });
  if (!context) return null;
  layer.appendChild(canvas);
  host.prepend(layer);

  let renderer;
  try {
    renderer = new THREE.WebGLRenderer({ canvas, context, alpha: true, antialias: false, powerPreference: 'low-power' });
  } catch {
    layer.remove();
    return null;
  }

  window.THREE = THREE;
  const scene = new THREE.Scene();
  const camera = new THREE.PerspectiveCamera(42, 1, 0.1, 100);
  camera.position.z = 9;

  const rig = new THREE.Group();
  scene.add(rig);

  const form = new THREE.Mesh(
    new THREE.IcosahedronGeometry(isMobile ? 1.48 : 2.05, 1),
    new THREE.MeshBasicMaterial({ color: '#f0a16f', wireframe: true, transparent: true, opacity: 0.34 })
  );
  form.position.set(2.45, 0.1, -0.7);
  rig.add(form);

  const ring = new THREE.Mesh(
    new THREE.TorusGeometry(isMobile ? 2 : 2.7, 0.006, 4, isMobile ? 72 : 120),
    new THREE.MeshBasicMaterial({ color: '#b5d7eb', transparent: true, opacity: 0.34 })
  );
  ring.position.copy(form.position);
  ring.rotation.set(0.9, 0.36, -0.52);
  rig.add(ring);

  const particleCount = isMobile ? 130 : 440;
  const positions = new Float32Array(particleCount * 3);
  const velocities = new Float32Array(particleCount * 3);
  for (let i = 0; i < particleCount; i += 1) {
    const p = i * 3;
    positions[p] = (Math.random() - 0.5) * 12;
    positions[p + 1] = (Math.random() - 0.5) * 7;
    positions[p + 2] = (Math.random() - 0.5) * 4;
    velocities[p] = (Math.random() - 0.5) * 0.0016;
    velocities[p + 1] = (Math.random() - 0.5) * 0.0013;
    velocities[p + 2] = (Math.random() - 0.5) * 0.0007;
  }
  const geometry = new THREE.BufferGeometry();
  geometry.setAttribute('position', new THREE.BufferAttribute(positions, 3));
  const particles = new THREE.Points(geometry, new THREE.PointsMaterial({
    color: '#e5f3fb', size: isMobile ? 0.022 : 0.028, transparent: true, opacity: 0.64,
    sizeAttenuation: true, depthWrite: false,
  }));
  scene.add(particles);

  const pointer = { x: 0, y: 0, targetX: 0, targetY: 0 };
  const onPointerMove = (event) => {
    pointer.targetX = (event.clientX / Math.max(1, window.innerWidth) - 0.5) * 0.72;
    pointer.targetY = (event.clientY / Math.max(1, window.innerHeight) - 0.5) * -0.42;
  };
  let visible = false;
  const onScroll = () => {
    if (!visible) return;
    const rect = host.getBoundingClientRect();
    rig.position.y = THREE.MathUtils.clamp(rect.top / Math.max(1, window.innerHeight), -0.65, 0.65) * 0.45;
  };
  window.addEventListener('pointermove', onPointerMove, { passive: true });
  window.addEventListener('scroll', onScroll, { passive: true });

  const resize = () => {
    const rect = host.getBoundingClientRect();
    if (!rect.width || !rect.height) return;
    camera.aspect = rect.width / rect.height;
    camera.updateProjectionMatrix();
    renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, isMobile ? 1.15 : 1.5));
    renderer.setSize(rect.width, rect.height, false);
  };
  const resizeObserver = new ResizeObserver(resize);
  resizeObserver.observe(host);
  resize();

  // The loop only exists while the hero is on screen and the tab is visible, and
  // it draws at ~30 fps (the drift is slow), scaling each step by elapsed time.
  let frame = 0;
  let running = false;
  let last = 0;
  const render = (time) => {
    frame = requestAnimationFrame(render);
    if (time - last < 30) return;
    const step = last ? Math.min((time - last) / 16.7, 4) : 1;
    last = time;
    pointer.x += (pointer.targetX - pointer.x) * 0.035 * step;
    pointer.y += (pointer.targetY - pointer.y) * 0.035 * step;
    rig.rotation.y = pointer.x + Math.sin(time * 0.00016) * 0.08;
    rig.rotation.x = pointer.y + Math.cos(time * 0.00013) * 0.05;
    form.rotation.x += 0.0007 * step;
    form.rotation.y += 0.0011 * step;
    ring.rotation.z += 0.00035 * step;
    for (let i = 0; i < particleCount; i += 1) {
      const p = i * 3;
      positions[p] += velocities[p] * step;
      positions[p + 1] += velocities[p + 1] * step;
      positions[p + 2] += velocities[p + 2] * step;
      if (Math.abs(positions[p]) > 6) velocities[p] *= -1;
      if (Math.abs(positions[p + 1]) > 3.5) velocities[p + 1] *= -1;
      if (Math.abs(positions[p + 2]) > 2) velocities[p + 2] *= -1;
    }
    geometry.attributes.position.needsUpdate = true;
    renderer.render(scene, camera);
  };
  const update = () => {
    const shouldRun = visible && !document.hidden;
    if (shouldRun === running) return;
    running = shouldRun;
    cancelAnimationFrame(frame);
    if (running) {
      last = 0;
      onScroll();
      frame = requestAnimationFrame(render);
    }
  };
  const visibilityObserver = new IntersectionObserver(([entry]) => { visible = entry.isIntersecting; update(); });
  visibilityObserver.observe(host);
  document.addEventListener('visibilitychange', update);

  const cleanup = () => {
    running = false;
    cancelAnimationFrame(frame);
    document.removeEventListener('visibilitychange', update);
    resizeObserver.disconnect();
    visibilityObserver.disconnect();
    window.removeEventListener('pointermove', onPointerMove);
    window.removeEventListener('scroll', onScroll);
    geometry.dispose();
    form.geometry.dispose();
    form.material.dispose();
    ring.geometry.dispose();
    ring.material.dispose();
    particles.material.dispose();
    renderer.dispose();
    layer.remove();
  };
  // A page kept in the back/forward cache comes back as is, so only tear down on discard.
  window.addEventListener('pagehide', (event) => { if (!event.persisted) cleanup(); });
  return { renderer, scene, cleanup };
}
