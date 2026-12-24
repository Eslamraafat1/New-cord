import * as THREE from './three-lite';

window.THREE = window.THREE || THREE;

/** Lightweight pointer-reactive network for the contact section. */
export function initContactScene({ isMobile = false } = {}) {
  const canvas = document.querySelector('[data-contact-canvas]');
  const host = canvas?.parentElement;
  if (!canvas || !host || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

  let renderer;
  try {
    renderer = new THREE.WebGLRenderer({ canvas, alpha: true, antialias: false, powerPreference: 'low-power' });
  } catch {
    canvas.hidden = true;
    return;
  }

  const scene = new THREE.Scene();
  const camera = new THREE.OrthographicCamera(-8, 8, 5, -5, 0.1, 40);
  camera.position.z = 20;
  const count = isMobile ? 24 : 54;
  const positions = new Float32Array(count * 3);
  const velocities = [];
  const width = { value: 16 };
  const height = 10;

  for (let i = 0; i < count; i += 1) {
    positions[i * 3] = (Math.random() - 0.5) * width.value;
    positions[i * 3 + 1] = (Math.random() - 0.5) * height;
    positions[i * 3 + 2] = (Math.random() - 0.5) * 1.2;
    velocities.push({ x: (Math.random() - 0.5) * 0.13, y: (Math.random() - 0.5) * 0.13 });
  }

  const pointGeometry = new THREE.BufferGeometry();
  pointGeometry.setAttribute('position', new THREE.BufferAttribute(positions, 3));
  const points = new THREE.Points(pointGeometry, new THREE.PointsMaterial({
    color: '#f2a16f', size: isMobile ? 0.07 : 0.09, transparent: true, opacity: 0.9,
    blending: THREE.AdditiveBlending, depthWrite: false,
  }));
  scene.add(points);

  const maxSegments = (count * (count - 1)) / 2;
  const linePositions = new Float32Array(maxSegments * 6);
  const lineGeometry = new THREE.BufferGeometry();
  lineGeometry.setAttribute('position', new THREE.BufferAttribute(linePositions, 3).setUsage(THREE.DynamicDrawUsage));
  lineGeometry.setDrawRange(0, 0);
  scene.add(new THREE.LineSegments(lineGeometry, new THREE.LineBasicMaterial({
    color: '#c3622a', transparent: true, opacity: 0.24, depthWrite: false,
  })));

  const pointer = { x: 0, y: 0, active: false };
  host.addEventListener('pointermove', (event) => {
    const rect = host.getBoundingClientRect();
    pointer.x = ((event.clientX - rect.left) / rect.width - 0.5) * width.value;
    pointer.y = (0.5 - (event.clientY - rect.top) / rect.height) * height;
    pointer.active = true;
  }, { passive: true });
  host.addEventListener('pointerleave', () => { pointer.active = false; }, { passive: true });

  const resize = () => {
    const rect = host.getBoundingClientRect();
    if (!rect.width || !rect.height) return;
    const aspect = rect.width / rect.height;
    width.value = height * aspect;
    camera.left = -width.value / 2;
    camera.right = width.value / 2;
    camera.top = height / 2;
    camera.bottom = -height / 2;
    camera.updateProjectionMatrix();
    renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, isMobile ? 1 : 1.35));
    renderer.setSize(rect.width, rect.height, false);
  };
  const resizeObserver = new ResizeObserver(resize);
  resizeObserver.observe(host);
  resize();

  // The loop is scheduled only while the section is on screen and the tab is visible.
  let visible = false;
  let running = false;
  let frame = 0;
  let priorTime = 0;

  const render = (time) => {
    frame = requestAnimationFrame(render);
    const dt = priorTime ? Math.min((time - priorTime) / 1000, 0.04) : 0.016;
    priorTime = time;
    const limitX = width.value / 2;
    const limitY = height / 2;

    for (let i = 0; i < count; i += 1) {
      const xIndex = i * 3;
      const yIndex = xIndex + 1;
      if (pointer.active && i % 3 === 0) {
        velocities[i].x += (pointer.x - positions[xIndex]) * 0.0007;
        velocities[i].y += (pointer.y - positions[yIndex]) * 0.0007;
      }
      positions[xIndex] += velocities[i].x * dt * 60;
      positions[yIndex] += velocities[i].y * dt * 60;
      velocities[i].x *= 0.997;
      velocities[i].y *= 0.997;
      if (positions[xIndex] > limitX || positions[xIndex] < -limitX) velocities[i].x *= -1;
      if (positions[yIndex] > limitY || positions[yIndex] < -limitY) velocities[i].y *= -1;
    }

    let vertexCount = 0;
    for (let i = 0; i < count; i += 1) {
      for (let j = i + 1; j < count; j += 1) {
        const ax = positions[i * 3];
        const ay = positions[i * 3 + 1];
        const bx = positions[j * 3];
        const by = positions[j * 3 + 1];
        const dx = ax - bx;
        const dy = ay - by;
        if (dx * dx + dy * dy > 3.6) continue;
        linePositions[vertexCount * 3] = ax;
        linePositions[vertexCount * 3 + 1] = ay;
        linePositions[vertexCount * 3 + 2] = positions[i * 3 + 2];
        linePositions[vertexCount * 3 + 3] = bx;
        linePositions[vertexCount * 3 + 4] = by;
        linePositions[vertexCount * 3 + 5] = positions[j * 3 + 2];
        vertexCount += 2;
      }
    }

    pointGeometry.attributes.position.needsUpdate = true;
    lineGeometry.attributes.position.needsUpdate = true;
    lineGeometry.setDrawRange(0, vertexCount);
    renderer.render(scene, camera);
  };
  const update = () => {
    const shouldRun = visible && !document.hidden;
    if (shouldRun === running) return;
    running = shouldRun;
    cancelAnimationFrame(frame);
    if (running) {
      priorTime = 0;
      frame = requestAnimationFrame(render);
    }
  };
  const visibilityObserver = new IntersectionObserver(([entry]) => { visible = entry.isIntersecting; update(); });
  visibilityObserver.observe(host);
  document.addEventListener('visibilitychange', update);

  // A page kept in the back/forward cache comes back as is, so only tear down on discard.
  window.addEventListener('pagehide', (event) => {
    if (event.persisted) return;
    running = false;
    document.removeEventListener('visibilitychange', update);
    cancelAnimationFrame(frame);
    resizeObserver.disconnect();
    visibilityObserver.disconnect();
    pointGeometry.dispose();
    lineGeometry.dispose();
    renderer.dispose();
  }, { once: true });
}
