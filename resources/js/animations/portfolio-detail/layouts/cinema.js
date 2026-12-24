import { whenReady, youtubeFrame } from '../core';

// VIDEO: the letterbox opens, a timecode runs with the scroll, the poster
// becomes the player on click and the reel swaps scenes.
export function cinema({ root, gsap, ScrollTrigger, reduced, rtl }) {
  const hero = root.querySelector('.pd-cine');
  if (hero) {
    if (reduced) hero.classList.add('is-open');
    else whenReady(() => hero.classList.add('is-open'));
  }

  const timecode = root.querySelector('[data-pd-timecode]');
  if (timecode) {
    const pad = (n) => String(n).padStart(2, '0');
    let last = -1;
    ScrollTrigger.create({
      trigger: document.documentElement,
      start: 'top top',
      end: 'bottom bottom',
      onUpdate: ({ progress }) => {
        const frames = Math.round(progress * 90 * 24);
        if (frames === last) return;
        last = frames;
        const seconds = Math.floor(frames / 24);
        timecode.textContent = `00:${pad(Math.floor(seconds / 60))}:${pad(seconds % 60)}:${pad(frames % 24)}`;
      },
    });
  }

  const screen = root.querySelector('[data-pd-screen]');
  const frame = root.querySelector('[data-pd-screen-frame]');
  if (!screen || !frame) return;

  if (!reduced) {
    gsap.fromTo(screen, { scale: 0.9, y: 30 }, {
      scale: 1, y: 0, ease: 'none',
      scrollTrigger: { trigger: screen, start: 'top 98%', end: 'top 45%', scrub: 0.6 },
    });
  }

  const play = (id, title) => frame.replaceChildren(youtubeFrame(id, title));
  const poster = (id, title) => {
    const button = document.createElement('button');
    button.type = 'button';
    button.className = 'pd-yt';
    button.dataset.pdYt = id;
    button.setAttribute('aria-label', `${rtl ? 'تشغيل:' : 'Play:'} ${title}`);
    const img = new Image();
    img.src = `https://i.ytimg.com/vi/${encodeURIComponent(id)}/hqdefault.jpg`;
    img.alt = title;
    img.decoding = 'async';
    const icon = document.createElement('span');
    icon.className = 'pd-yt__play';
    icon.setAttribute('aria-hidden', 'true');
    const label = document.createElement('span');
    label.className = 'pd-yt__title';
    label.setAttribute('aria-hidden', 'true');
    label.textContent = title;
    button.append(img, icon, label);
    frame.replaceChildren(button);
  };

  frame.addEventListener('click', (event) => {
    const button = event.target.closest('[data-pd-yt]');
    if (!button) return;
    play(button.dataset.pdYt, button.querySelector('img')?.alt);
  });

  const scenes = [...root.querySelectorAll('[data-pd-scene]')];
  scenes.forEach((scene) => {
    scene.addEventListener('click', () => {
      const wasPlaying = Boolean(frame.querySelector('iframe'));
      scenes.forEach((s) => {
        s.classList.toggle('is-on', s === scene);
        s.setAttribute('aria-pressed', String(s === scene));
      });
      screen.classList.toggle('is-vertical', scene.dataset.vertical === '1');
      if (wasPlaying) play(scene.dataset.pdScene, scene.dataset.title);
      else poster(scene.dataset.pdScene, scene.dataset.title);
      ScrollTrigger.refresh();
      const top = screen.getBoundingClientRect().top;
      if (top < 0 || top > window.innerHeight * 0.5) {
        if (window.cordLenis) window.cordLenis.scrollTo(screen, { offset: -110 });
        else screen.scrollIntoView({ behavior: reduced ? 'auto' : 'smooth', block: 'start' });
      }
    });
  });
}
