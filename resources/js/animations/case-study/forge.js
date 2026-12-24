// Particle "forge" for the case-study manifest stage. The header image is sampled
// into a grid of points that swirl in from a nebula, settle into the picture, then
// burst into a sparse star field behind the statement. Raw WebGL with one draw call:
// all motion lives in the vertex shader, the CPU only updates a few uniforms.
// Frames are drawn only while the stage is on screen.

const VERT = `
attribute vec2 aTarget;
attribute vec3 aScatter;
attribute vec4 aColor;
attribute float aSeed;
uniform vec2 uRes;
uniform vec2 uImg;
uniform vec2 uOffset;
uniform vec2 uMouse;
uniform float uMouseOn;
uniform float uForm;
uniform float uBurst;
uniform float uTime;
uniform float uCell;
uniform float uDpr;
varying vec4 vColor;

const vec3 COPPER = vec3(0.765, 0.384, 0.165);
const vec3 PEACH = vec3(0.941, 0.682, 0.502);

void main() {
  float f = clamp((uForm - aSeed * 0.3) / 0.7, 0.0, 1.0);
  f = f * f * (3.0 - 2.0 * f);
  float b = uBurst * uBurst * (3.0 - 2.0 * uBurst);

  vec2 target = aTarget * uImg + uOffset;
  vec2 cloud = aScatter.xy * uRes * vec2(0.56, 0.62);
  float swirl = (1.0 - f) * (1.8 + aScatter.z * 2.4);
  float c = cos(swirl);
  float s = sin(swirl);
  vec2 p = mix(mat2(c, s, -s, c) * cloud, target, f);

  float drift = 1.2 + 18.0 * (1.0 - f) + 14.0 * b;
  p += vec2(sin(uTime * 0.7 + aSeed * 43.0), cos(uTime * 0.55 + aSeed * 71.0)) * drift;

  vec2 away = aScatter.xy * uRes * 0.64 + normalize(aTarget + 0.0001) * uRes.x * 0.14;
  p = mix(p, away, b);

  vec2 m = p - uMouse;
  float md = length(m);
  p += (m / max(md, 0.001)) * max(0.0, 130.0 - md) * 0.6 * uMouseOn * (1.0 - b);

  gl_Position = vec4(p / (uRes * 0.5), 0.0, 1.0);
  float size = uCell * mix(0.7 + aSeed * 1.4, 1.4, f) * mix(1.0, 0.5 + aSeed * 0.6, b);
  gl_PointSize = max(1.0, size * uDpr);

  vec3 warm = mix(COPPER, PEACH, aSeed);
  vec3 col = mix(warm, aColor.rgb, f * aColor.a);
  col = mix(col, mix(PEACH, vec3(1.0), aSeed), b * 0.7);
  float alpha = mix(0.5 + 0.35 * aSeed, aColor.a, f);
  alpha = mix(alpha, step(0.84, aSeed) * 0.75 + 0.03, b);
  vColor = vec4(col, alpha);
}`;

const FRAG = `
precision mediump float;
varying vec4 vColor;
void main() {
  vec2 c = gl_PointCoord - 0.5;
  float a = vColor.a * smoothstep(0.25, 0.05, dot(c, c));
  if (a < 0.004) discard;
  gl_FragColor = vec4(vColor.rgb * a, a);
}`;

function shader(gl, type, source) {
  const sh = gl.createShader(type);
  gl.shaderSource(sh, source);
  gl.compileShader(sh);
  if (!gl.getShaderParameter(sh, gl.COMPILE_STATUS)) throw new Error(gl.getShaderInfoLog(sh) || 'shader');
  return sh;
}

function loadImage(src) {
  return new Promise((resolve, reject) => {
    const img = new Image();
    img.decoding = 'async';
    img.onload = () => resolve(img);
    img.onerror = reject;
    img.src = src;
  });
}

// One point per cell of a grid laid over the picture. Transparent cells (and the
// white plate of a logo) become "dust": part of the nebula, invisible once formed.
function sample(img, logo, budget) {
  const ar = img.naturalWidth / img.naturalHeight || 1.6;
  const cols = Math.max(24, Math.round(Math.sqrt(budget * ar)));
  const rows = Math.max(16, Math.round(cols / ar));
  const canvas = document.createElement('canvas');
  canvas.width = cols;
  canvas.height = rows;
  const ctx = canvas.getContext('2d', { willReadFrequently: true });
  ctx.drawImage(img, 0, 0, cols, rows);
  const px = ctx.getImageData(0, 0, cols, rows).data;
  const n = cols * rows;
  // Photos: stretch the tonal range (2nd..98th luminance percentile) so a dark, flat
  // picture still reads as dots on navy. The gain is capped so noise is not amplified;
  // logos keep their exact colours.
  let lo = 0;
  let span = 1;
  if (!logo) {
    const hist = new Uint32Array(256);
    let count = 0;
    for (let k = 0; k < px.length; k += 4) {
      if (px[k + 3] < 90) continue;
      hist[(px[k] * 54 + px[k + 1] * 183 + px[k + 2] * 19) >> 8] += 1;
      count += 1;
    }
    const at = (q) => {
      let acc = 0;
      for (let v = 0; v < 256; v += 1) {
        acc += hist[v];
        if (acc >= q * count) return v / 255;
      }
      return 1;
    };
    if (count) {
      lo = at(0.02);
      span = Math.max(at(0.98) - lo, 1 / 1.8);
    }
  }
  const level = (v) => Math.min(1, Math.max(0, (v - lo) / span));
  const target = new Float32Array(n * 2);
  const scatter = new Float32Array(n * 3);
  const color = new Float32Array(n * 4);
  const seed = new Float32Array(n);
  for (let y = 0, i = 0; y < rows; y += 1) {
    for (let x = 0; x < cols; x += 1, i += 1) {
      const k = i * 4;
      const r = level(px[k] / 255);
      const g = level(px[k + 1] / 255);
      const b = level(px[k + 2] / 255);
      const a = px[k + 3] / 255;
      target[i * 2] = (x + 0.5 + (Math.random() - 0.5) * 0.5) / cols - 0.5;
      target[i * 2 + 1] = 0.5 - (y + 0.5 + (Math.random() - 0.5) * 0.5) / rows;
      const angle = Math.random() * Math.PI * 2;
      const radius = Math.pow(Math.random(), 0.7);
      scatter[i * 3] = Math.cos(angle) * radius;
      scatter[i * 3 + 1] = Math.sin(angle) * radius;
      scatter[i * 3 + 2] = Math.random() * 2 - 1;
      let real = a > 0.35 ? Math.min(1, a) : 0;
      const hi = Math.max(r, g, b);
      const lo = Math.min(r, g, b);
      if (logo && lo > 0.88 && hi - lo < 0.1) real = 0;
      // Lift the darkest tones a touch so the picture still reads on navy.
      const lift = logo ? 0.16 : 0.05;
      color[k] = r + (1 - r) * lift;
      color[k + 1] = g + (1 - g) * lift;
      color[k + 2] = b + (1 - b) * lift;
      color[k + 3] = real;
      seed[i] = Math.random();
    }
  }
  return { n, cols, ar, target, scatter, color, seed };
}

export async function mountForge(section, { isMobile }) {
  const field = section.querySelector('[data-csd-mf-field]');
  const still = section.querySelector('[data-csd-mf-still]');
  const pin = section.querySelector('[data-csd-mf-pin]') || section;
  const source = still?.querySelector('img');
  if (!field || !source) return null;

  const canvas = document.createElement('canvas');
  canvas.className = 'csd-manifest__canvas';
  canvas.setAttribute('aria-hidden', 'true');
  const gl = canvas.getContext('webgl', {
    alpha: true, antialias: false, depth: false, stencil: false, premultipliedAlpha: true, powerPreference: 'low-power',
  });
  if (!gl) return null;

  let pts;
  let program;
  try {
    const img = await loadImage(source.currentSrc || source.src);
    const budget = isMobile ? 6500 : window.innerWidth < 1100 ? 12000 : 20000;
    pts = sample(img, !!still.querySelector('.cs-stage--logo'), budget);
    program = gl.createProgram();
    gl.attachShader(program, shader(gl, gl.VERTEX_SHADER, VERT));
    gl.attachShader(program, shader(gl, gl.FRAGMENT_SHADER, FRAG));
    gl.linkProgram(program);
    if (!gl.getProgramParameter(program, gl.LINK_STATUS)) throw new Error('link');
  } catch {
    return null;
  }

  gl.useProgram(program);
  const attribute = (name, data, size) => {
    const loc = gl.getAttribLocation(program, name);
    const buffer = gl.createBuffer();
    gl.bindBuffer(gl.ARRAY_BUFFER, buffer);
    gl.bufferData(gl.ARRAY_BUFFER, data, gl.STATIC_DRAW);
    gl.enableVertexAttribArray(loc);
    gl.vertexAttribPointer(loc, size, gl.FLOAT, false, 0, 0);
  };
  attribute('aTarget', pts.target, 2);
  attribute('aScatter', pts.scatter, 3);
  attribute('aColor', pts.color, 4);
  attribute('aSeed', pts.seed, 1);
  const u = {};
  ['uRes', 'uImg', 'uOffset', 'uMouse', 'uMouseOn', 'uForm', 'uBurst', 'uTime', 'uCell', 'uDpr'].forEach((name) => {
    u[name] = gl.getUniformLocation(program, name);
  });
  gl.disable(gl.DEPTH_TEST);
  gl.enable(gl.BLEND);
  gl.blendFunc(gl.ONE, gl.ONE_MINUS_SRC_ALPHA);
  gl.clearColor(0, 0, 0, 0);

  field.prepend(canvas);
  section.classList.add('has-gl');

  const state = {
    form: 0, burst: 0, mouseX: 0, mouseY: 0, mouseOn: 0, mouseTarget: 0, time: 0,
  };
  let visible = false;
  let raf = 0;
  let last = 0;
  let lost = false;

  // Layout is read here only: the formed picture sits exactly where the (hidden)
  // still image is laid out by CSS, so breakpoints stay in the stylesheet.
  const measure = () => {
    const box = field.getBoundingClientRect();
    const frame = source.getBoundingClientRect();
    if (!box.width || !box.height) return;
    const dpr = Math.min(window.devicePixelRatio || 1, 1.5);
    const w = Math.round(box.width * dpr);
    const h = Math.round(box.height * dpr);
    if (canvas.width !== w || canvas.height !== h) {
      canvas.width = w;
      canvas.height = h;
    }
    let fw = frame.width || box.width * 0.5;
    let fh = frame.height || fw / pts.ar;
    if (fw / fh > pts.ar) fw = fh * pts.ar;
    else fh = fw / pts.ar;
    gl.viewport(0, 0, w, h);
    gl.uniform2f(u.uRes, box.width, box.height);
    gl.uniform2f(u.uImg, fw, fh);
    gl.uniform2f(u.uOffset, frame.left + frame.width / 2 - (box.left + box.width / 2), (box.top + box.height / 2) - (frame.top + frame.height / 2));
    gl.uniform1f(u.uCell, fw / pts.cols);
    gl.uniform1f(u.uDpr, dpr);
  };

  const continuous = !isMobile;
  const draw = (now) => {
    raf = 0;
    if (!visible || lost || document.hidden) return;
    const dt = last ? Math.min(0.05, (now - last) / 1000) : 0.016;
    last = now;
    state.time += dt;
    state.mouseOn += (state.mouseTarget - state.mouseOn) * 0.08;
    gl.clear(gl.COLOR_BUFFER_BIT);
    gl.uniform1f(u.uForm, state.form);
    gl.uniform1f(u.uBurst, state.burst);
    gl.uniform1f(u.uTime, state.time);
    gl.uniform2f(u.uMouse, state.mouseX, state.mouseY);
    gl.uniform1f(u.uMouseOn, state.mouseOn);
    gl.drawArrays(gl.POINTS, 0, pts.n);
    if (continuous || Math.abs(state.mouseTarget - state.mouseOn) > 0.004) raf = requestAnimationFrame(draw);
    else last = 0;
  };
  const kick = () => {
    if (!raf && visible && !lost) raf = requestAnimationFrame(draw);
  };

  measure();
  let pendingMeasure = false;
  const ro = new ResizeObserver(() => {
    if (pendingMeasure) return;
    pendingMeasure = true;
    requestAnimationFrame(() => {
      pendingMeasure = false;
      measure();
      kick();
    });
  });
  ro.observe(field);

  const io = new IntersectionObserver(([entry]) => {
    visible = entry.isIntersecting;
    if (visible) {
      last = 0;
      kick();
    } else if (raf) {
      cancelAnimationFrame(raf);
      raf = 0;
    }
  });
  io.observe(pin);

  // Pointer pushes the particles aside (fine pointers only; touch scroll stays clean).
  if (window.matchMedia('(hover: hover) and (pointer: fine)').matches) {
    pin.addEventListener('pointermove', (event) => {
      const box = canvas.getBoundingClientRect();
      state.mouseX = event.clientX - (box.left + box.width / 2);
      state.mouseY = (box.top + box.height / 2) - event.clientY;
      state.mouseTarget = 1;
      kick();
    }, { passive: true });
    pin.addEventListener('pointerleave', () => {
      state.mouseTarget = 0;
      kick();
    });
  }

  // A frame skipped while the tab was hidden ends the loop; pick it up again on return.
  document.addEventListener('visibilitychange', () => {
    if (!document.hidden) {
      last = 0;
      kick();
    }
  });

  canvas.addEventListener('webglcontextlost', (event) => {
    event.preventDefault();
    lost = true;
    section.classList.remove('has-gl');
  });
  // A page kept in the back/forward cache comes back as is; only free the GPU on discard.
  window.addEventListener('pagehide', (event) => {
    if (event.persisted) return;
    io.disconnect();
    ro.disconnect();
    gl.getExtension('WEBGL_lose_context')?.loseContext();
  });

  return {
    set(form, burst) {
      state.form = form;
      state.burst = burst;
      kick();
    },
    measure() {
      measure();
      kick();
    },
  };
}
