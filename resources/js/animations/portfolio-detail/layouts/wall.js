import { copyText, toast } from '../core';

// GRAPHICS & PHOTOGRAPHY: a spotlight follows the visitor across the wall, the
// framed work leans slightly, and a palette is sampled from the work itself.
export function wall({ root, gsap, reduced, finePointer }) {
  const hero = root.querySelector('[data-pd-hero]');
  const frame = root.querySelector('.pd-art__frame');

  if (hero && finePointer && !reduced) {
    const spot = { x: 50, y: 30 };
    const paint = () => {
      hero.style.setProperty('--sx', `${spot.x}%`);
      hero.style.setProperty('--sy', `${spot.y}%`);
    };
    const sx = gsap.quickTo(spot, 'x', { duration: 1.4, ease: 'power3.out', onUpdate: paint });
    const sy = gsap.quickTo(spot, 'y', { duration: 1.4, ease: 'power3.out', onUpdate: paint });
    const ry = frame ? gsap.quickTo(frame, 'rotationY', { duration: 1, ease: 'power3.out' }) : null;
    if (frame) gsap.set(frame, { transformPerspective: 1400 });
    hero.addEventListener('pointermove', (event) => {
      const box = hero.getBoundingClientRect();
      const px = (event.clientX - box.left) / box.width;
      sx(px * 100);
      sy(((event.clientY - box.top) / box.height) * 100);
      ry?.((px - 0.5) * 8);
    });
    hero.addEventListener('pointerleave', () => { sx(50); sy(30); ry?.(0); });
  }

  const palette = root.querySelector('[data-pd-palette]');
  const art = root.querySelector('[data-pd-art-img]');
  if (palette && art) samplePalette(art, palette);
}

function samplePalette(art, palette) {
  const chips = palette.querySelector('[data-pd-chips]');
  // Load a same-origin copy so the canvas is readable whatever host serves media.
  const probe = new Image();
  probe.decoding = 'async';
  try {
    probe.src = `${window.location.origin}${new URL(art.currentSrc || art.src, window.location.href).pathname}`;
  } catch {
    return;
  }
  probe.addEventListener('load', () => {
    const colors = dominantColors(probe);
    if (colors.length < 3) return;
    colors.forEach((hex, i) => {
      const chip = document.createElement('button');
      chip.type = 'button';
      chip.className = 'pd-chip';
      chip.style.setProperty('--c', hex);
      chip.style.setProperty('--i', i);
      chip.setAttribute('aria-label', hex);
      chip.innerHTML = '<i aria-hidden="true"></i><span></span>';
      chip.querySelector('span').textContent = hex.toUpperCase();
      chip.addEventListener('click', async () => {
        if (!(await copyText(hex.toUpperCase()))) return;
        chip.classList.add('is-copied');
        // LRI/PDI isolate the code so "#" stays in front on Arabic pages.
        toast(`${chips.dataset.copy} \u2066${hex.toUpperCase()}\u2069`);
        setTimeout(() => chip.classList.remove('is-copied'), 1600);
      });
      chips.appendChild(chip);
    });
    palette.hidden = false;
  }, { once: true });
}

// Coarse colour buckets over a thumbnail, most common first, kept distinct.
function dominantColors(img, count = 6) {
  const size = 56;
  const canvas = document.createElement('canvas');
  canvas.width = size;
  canvas.height = size;
  const context = canvas.getContext('2d', { willReadFrequently: true });
  let data;
  try {
    context.drawImage(img, 0, 0, size, size);
    data = context.getImageData(0, 0, size, size).data;
  } catch {
    return [];
  }
  const buckets = new Map();
  for (let i = 0; i < data.length; i += 4) {
    if (data[i + 3] < 200) continue;
    const key = ((data[i] >> 4) << 8) | ((data[i + 1] >> 4) << 4) | (data[i + 2] >> 4);
    const bucket = buckets.get(key) || { n: 0, r: 0, g: 0, b: 0 };
    bucket.n += 1;
    bucket.r += data[i];
    bucket.g += data[i + 1];
    bucket.b += data[i + 2];
    buckets.set(key, bucket);
  }
  const picked = [];
  [...buckets.values()].sort((a, b) => b.n - a.n).some(({ n, r, g, b }) => {
    const color = [r / n, g / n, b / n].map(Math.round);
    if (picked.every((p) => Math.hypot(p[0] - color[0], p[1] - color[1], p[2] - color[2]) > 48)) picked.push(color);
    return picked.length >= count;
  });
  return picked.map((rgb) => `#${rgb.map((v) => v.toString(16).padStart(2, '0')).join('')}`);
}
