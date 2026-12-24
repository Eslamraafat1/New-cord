// WEB: the browser window tilts up into place as it scrolls in (container
// scroll), and the size switcher resizes it like a responsive preview.
const SIZES = {
  desktop: { width: 1, ratio: 9 / 16 },
  tablet: { width: 0.6, ratio: 4 / 3 },
  mobile: { width: 0.36, ratio: 19 / 9, min: 210, max: 390 },
};

export function browser({ root, gsap, ScrollTrigger, reduced, isMobile }) {
  const stage = root.querySelector('[data-pd-browser-stage]');
  const frame = root.querySelector('[data-pd-browser]');
  if (!stage || !frame) return;
  const view = frame.querySelector('.pd-browser__view');

  if (!reduced) {
    gsap.fromTo(frame, { '--tilt': isMobile ? '14deg' : '26deg', '--lift': isMobile ? 1.02 : 1.06 }, {
      '--tilt': '0deg',
      '--lift': 1,
      ease: 'none',
      scrollTrigger: { trigger: stage, start: 'top 92%', end: 'top 22%', scrub: 0.5 },
    });
  }

  const buttons = [...root.querySelectorAll('[data-pd-size]')];
  let current = 'desktop';
  const apply = (name, animate = true) => {
    const size = SIZES[name];
    const room = stage.clientWidth - parseFloat(getComputedStyle(stage).paddingLeft) * 2;
    const full = Math.min(1180, room);
    let width = full * size.width;
    if (size.min) width = Math.max(size.min, Math.min(size.max, width));
    width = Math.min(width, full);
    const height = Math.min(width * size.ratio, window.innerHeight * 0.78);
    const vars = { duration: animate && !reduced ? 0.9 : 0, ease: 'expo.inOut', overwrite: true };
    gsap.to(frame, { width, ...vars });
    gsap.to(view, { height, ...vars, onComplete: () => ScrollTrigger.refresh() });
    view.style.aspectRatio = 'auto';
    frame.dataset.size = name;
  };

  buttons.forEach((button) => {
    button.addEventListener('click', () => {
      current = button.dataset.pdSize;
      buttons.forEach((b) => b.setAttribute('aria-pressed', String(b === button)));
      apply(current);
    });
  });

  let resizeTimer;
  window.addEventListener('resize', () => {
    if (frame.dataset.size === 'desktop' && !view.style.height) return;
    clearTimeout(resizeTimer);
    resizeTimer = setTimeout(() => apply(current, false), 200);
  });
}
