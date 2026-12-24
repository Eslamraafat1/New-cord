// About hero cord: a verlet rope hung across the hero and woven through the
// headline. It is drawn on a canvas behind the title and, in alternating
// bands over the title, on a canvas in front of it, so it reads as passing
// over and under the letters. The pointer drags and plucks it, scrolling
// swings it and pulls it taut. The loop sleeps once the rope settles and
// whenever the hero is off-screen or the tab is hidden.

const STRANDS = ['#c3622a', '#f0ae80', '#9b4519'];
const SUB = 6; // Catmull-Rom samples per rope segment

export function initCord(root, { rtl = false, isMobile = false, reduced = false } = {}) {
  const back = root.querySelector('.abx-hero__cord--back');
  const front = root.querySelector('.abx-hero__cord--front');
  const title = root.querySelector('[data-abx-title]');
  if (!back || !front || !title) return null;
  const bctx = back.getContext('2d');
  const fctx = front.getContext('2d');
  if (!bctx || !fctx) return null;

  const N = isMobile ? 30 : 52;
  const pts = Array.from({ length: N }, () => ({ x: 0, y: 0, px: 0, py: 0 }));
  const M = (N - 1) * SUB + 1;
  const cx = new Float32Array(M);
  const cy = new Float32Array(M);
  const cs = new Float32Array(M);
  const radius = isMobile ? 2.4 : 4;
  const pitch = isMobile ? 22 : 34;
  const lineW = isMobile ? 1.9 : 2.6;

  let W = 0;
  let H = 0;
  let dpr = 1;
  let baseSeg = 1;
  let tautSeg = 1;
  let seg = 1;
  let bandLeft = 0;
  let bandRight = 0;
  let bandTop = 0;
  let bandBottom = 0;
  let band = 60;
  let A = { x: 0, y: 0 };
  let B = { x: 0, y: 0 };
  let phase = 0;
  let reveal = reduced ? 1 : 0;
  let revealFrom = 0;
  let started = reduced;
  let tension = 0;
  let frame = 0;
  let running = false;
  let visible = true;
  let calm = 0;
  let lastInput = 0;
  let lastScroll = window.scrollY;
  const pointer = { x: -1e4, y: -1e4, vx: 0, vy: 0, t: 0 };

  function layout() {
    // Reads first, then writes.
    const r = root.getBoundingClientRect();
    const t = title.getBoundingClientRect();
    const nextW = r.width;
    const nextH = r.height;
    const tTop = t.top - r.top;
    const tH = t.height;
    bandLeft = t.left - r.left;
    bandRight = bandLeft + t.width;
    bandTop = tTop - 10;
    bandBottom = tTop + tH * 0.92;
    W = nextW;
    H = nextH;
    dpr = Math.min(window.devicePixelRatio || 1, isMobile ? 2 : 1.6);
    [back, front].forEach((c) => { c.width = Math.round(W * dpr); c.height = Math.round(H * dpr); });
    const y0 = tTop + tH * (isMobile ? 0.3 : 0.32);
    const sag = tH * (isMobile ? 0.42 : 0.44);
    A = { x: -14, y: y0 };
    B = { x: W + 14, y: y0 };
    const span = B.x - A.x;
    baseSeg = (span + (8 * sag * sag) / (3 * span)) / (N - 1);
    tautSeg = (span * 1.004) / (N - 1);
    seg = baseSeg;
    band = isMobile ? 30 : 58;
    pts.forEach((p, i) => {
      const u = i / (N - 1);
      p.x = A.x + span * u;
      p.y = A.y + 4 * sag * u * (1 - u);
      p.px = p.x;
      p.py = p.y;
    });
  }

  function step() {
    const now = performance.now();
    const pointerLive = now - pointer.t < 140;
    const reach = isMobile ? 70 : 120;
    let energy = 0;
    for (let i = 1; i < N - 1; i++) {
      const p = pts[i];
      const vx = (p.x - p.px) * 0.985;
      const vy = (p.y - p.py) * 0.985;
      p.px = p.x;
      p.py = p.y;
      p.x += vx;
      p.y += vy + 0.45;
      if (pointerLive) {
        const dx = p.x - pointer.x;
        const dy = p.y - pointer.y;
        const d2 = dx * dx + dy * dy;
        if (d2 < reach * reach) {
          const f = 1 - Math.sqrt(d2) / reach;
          p.x += pointer.vx * 0.3 * f;
          p.y += pointer.vy * 0.3 * f;
        }
      }
      energy += vx * vx + vy * vy;
    }
    seg += ((baseSeg - (baseSeg - tautSeg) * tension) - seg) * 0.08;
    for (let k = 0; k < 16; k++) {
      pts[0].x = A.x; pts[0].y = A.y;
      pts[N - 1].x = B.x; pts[N - 1].y = B.y;
      for (let i = 0; i < N - 1; i++) {
        const a = pts[i];
        const b = pts[i + 1];
        const dx = b.x - a.x;
        const dy = b.y - a.y;
        const d = Math.sqrt(dx * dx + dy * dy) || 0.0001;
        const diff = (d - seg) / d;
        const aFixed = i === 0;
        const bFixed = i + 1 === N - 1;
        if (aFixed) { b.x -= dx * diff; b.y -= dy * diff; }
        else if (bFixed) { a.x += dx * diff; a.y += dy * diff; }
        else {
          a.x += dx * diff * 0.5; a.y += dy * diff * 0.5;
          b.x -= dx * diff * 0.5; b.y -= dy * diff * 0.5;
        }
      }
    }
    return energy;
  }

  // Dense centre line through the rope points (Catmull-Rom).
  function sample() {
    let m = 0;
    let s = 0;
    for (let i = 0; i < N - 1; i++) {
      const p0 = pts[Math.max(0, i - 1)];
      const p1 = pts[i];
      const p2 = pts[i + 1];
      const p3 = pts[Math.min(N - 1, i + 2)];
      for (let j = 0; j < SUB; j++) {
        const t = j / SUB;
        const t2 = t * t;
        const t3 = t2 * t;
        const x = 0.5 * ((2 * p1.x) + (-p0.x + p2.x) * t + (2 * p0.x - 5 * p1.x + 4 * p2.x - p3.x) * t2 + (-p0.x + 3 * p1.x - 3 * p2.x + p3.x) * t3);
        const y = 0.5 * ((2 * p1.y) + (-p0.y + p2.y) * t + (2 * p0.y - 5 * p1.y + 4 * p2.y - p3.y) * t2 + (-p0.y + 3 * p1.y - 3 * p2.y + p3.y) * t3);
        if (m) s += Math.hypot(x - cx[m - 1], y - cy[m - 1]);
        cx[m] = x; cy[m] = y; cs[m] = s; m++;
      }
    }
    const last = pts[N - 1];
    s += Math.hypot(last.x - cx[m - 1], last.y - cy[m - 1]);
    cx[m] = last.x; cy[m] = last.y; cs[m] = s;
    return s;
  }

  function strand(ctx, k, lo, hi) {
    const off = (k * Math.PI * 2) / 3;
    ctx.beginPath();
    for (let i = lo; i <= hi; i++) {
      const a = Math.max(0, i - 1);
      const b = Math.min(M - 1, i + 1);
      let nx = -(cy[b] - cy[a]);
      let ny = cx[b] - cx[a];
      const nl = Math.hypot(nx, ny) || 1;
      nx /= nl; ny /= nl;
      const w = radius * Math.sin(phase + (cs[i] / pitch) * Math.PI * 2 + off);
      const x = cx[i] + nx * w;
      const y = cy[i] + ny * w;
      if (i === lo) ctx.moveTo(x, y); else ctx.lineTo(x, y);
    }
    ctx.strokeStyle = STRANDS[k];
    ctx.lineWidth = lineW;
    ctx.stroke();
  }

  function paint(ctx, lo, hi, glow) {
    ctx.lineCap = 'round';
    ctx.lineJoin = 'round';
    if (glow) {
      ctx.beginPath();
      for (let i = lo; i <= hi; i++) { if (i === lo) ctx.moveTo(cx[i], cy[i]); else ctx.lineTo(cx[i], cy[i]); }
      ctx.strokeStyle = 'rgba(224, 122, 61, .16)';
      ctx.lineWidth = radius * 5.5;
      ctx.stroke();
    }
    for (let k = 2; k >= 0; k--) strand(ctx, k, lo, hi);
  }

  function draw() {
    const total = sample();
    // The cord is drawn in from the reading side: left in English, right in Arabic.
    let lo = 0;
    let hi = M - 1;
    if (reveal < 1) {
      const cut = total * reveal;
      if (rtl) { while (lo < M - 1 && cs[lo] < total - cut) lo++; }
      else { while (hi > 0 && cs[hi] > cut) hi--; }
    }
    [bctx, fctx].forEach((ctx) => { ctx.setTransform(dpr, 0, 0, dpr, 0, 0); ctx.clearRect(0, 0, W, H); });
    if (hi - lo < 2) return;
    paint(bctx, lo, hi, true);
    // Front pass: only inside alternating vertical bands across the title.
    fctx.save();
    fctx.beginPath();
    for (let x = bandLeft + band * 0.5; x < bandRight; x += band * 2) fctx.rect(x, bandTop, band, bandBottom - bandTop);
    fctx.clip();
    paint(fctx, lo, hi, false);
    fctx.restore();
  }

  function loop(now) {
    frame = 0;
    if (!running) return;
    if (document.hidden || !visible) { running = false; return; }
    if (started && reveal < 1) {
      if (!revealFrom) revealFrom = now;
      const t = Math.min(1, (now - revealFrom) / 1900);
      reveal = 1 - Math.pow(1 - t, 3);
    }
    const energy = step();
    phase += 0.035;
    draw();
    // Sleep once the rope has settled, or a few seconds after the last input
    // at the latest (any residual drift is sub-pixel by then).
    const quiet = now - lastInput;
    const settled = reveal >= 1 && quiet > 1600 && (energy < 0.02 * N || quiet > 4500);
    calm = settled ? calm + 1 : 0;
    if (calm > 20) { running = false; return; }
    frame = requestAnimationFrame(loop);
  }

  function wake() {
    lastInput = performance.now();
    calm = 0;
    if (reduced || running || !visible || document.hidden) return;
    running = true;
    frame = requestAnimationFrame(loop);
  }

  layout();
  if (reduced) { draw(); }

  let resizeQueued = 0;
  const onResize = () => {
    if (resizeQueued) return;
    resizeQueued = requestAnimationFrame(() => {
      resizeQueued = 0;
      layout();
      if (reduced) draw(); else { draw(); wake(); }
    });
  };
  const ro = 'ResizeObserver' in window ? new ResizeObserver(onResize) : null;
  if (ro) { ro.observe(root); ro.observe(title); } else window.addEventListener('resize', onResize);
  if (document.fonts && document.fonts.ready) document.fonts.ready.then(onResize).catch(() => {});

  if (reduced) return { start() {} };

  const io = 'IntersectionObserver' in window ? new IntersectionObserver(([entry]) => {
    visible = entry.isIntersecting;
    if (visible) wake();
  }) : null;
  if (io) io.observe(root);

  root.addEventListener('pointermove', (event) => {
    const r = root.getBoundingClientRect();
    const x = event.clientX - r.left;
    const y = event.clientY - r.top;
    const now = performance.now();
    if (now - pointer.t < 100) {
      pointer.vx = Math.max(-40, Math.min(40, x - pointer.x));
      pointer.vy = Math.max(-40, Math.min(40, y - pointer.y));
    } else { pointer.vx = 0; pointer.vy = 0; }
    pointer.x = x; pointer.y = y; pointer.t = now;
    wake();
  }, { passive: true });

  root.addEventListener('pointerdown', (event) => {
    const r = root.getBoundingClientRect();
    const x = event.clientX - r.left;
    const y = event.clientY - r.top;
    let best = 1;
    let bestD = Infinity;
    for (let i = 1; i < N - 1; i++) {
      const d = Math.hypot(pts[i].x - x, pts[i].y - y);
      if (d < bestD) { bestD = d; best = i; }
    }
    if (bestD > (isMobile ? 120 : 200)) return;
    const dir = y < pts[best].y ? 1 : -1;
    for (let i = 1; i < N - 1; i++) {
      const f = Math.exp(-((i - best) ** 2) / 18);
      pts[i].py = pts[i].y + dir * 16 * f;
    }
    wake();
  }, { passive: true });

  window.addEventListener('scroll', () => {
    const y = window.scrollY;
    const dy = Math.max(-60, Math.min(60, y - lastScroll));
    lastScroll = y;
    tension = Math.max(0, Math.min(1, y / Math.max(1, H * 0.85)));
    if (!visible) return;
    for (let i = 1; i < N - 1; i++) pts[i].py -= dy * 0.12 * Math.sin((Math.PI * i) / (N - 1));
    wake();
  }, { passive: true });

  document.addEventListener('visibilitychange', () => { if (!document.hidden) wake(); });

  // A page kept in the back/forward cache comes back as is, so only tear down on discard.
  window.addEventListener('pagehide', (event) => {
    if (event.persisted) return;
    running = false;
    cancelAnimationFrame(frame);
    ro?.disconnect();
    io?.disconnect();
  });

  draw();
  return {
    start() {
      started = true;
      revealFrom = 0;
      wake();
    },
  };
}
