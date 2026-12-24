import { whenReady } from '../core';

// MUSIC: the disc slides out of its sleeve and spins while on screen; the
// waveform fills as the page is read; the tonearm drops while the sample plays.
export function vinyl({ root, ScrollTrigger, reduced }) {
  const record = root.querySelector('[data-pd-record]');
  const wave = root.querySelector('[data-pd-wave]');

  if (record) {
    if (reduced) {
      record.classList.add('is-out');
    } else {
      whenReady(() => {
        record.classList.add('is-out');
        // Spin only while the record is visible.
        if ('IntersectionObserver' in window) {
          new IntersectionObserver(([entry]) => record.classList.toggle('is-spinning', entry.isIntersecting)).observe(record);
        } else {
          record.classList.add('is-spinning');
        }
      });
    }
    root.addEventListener('pd:video', ({ detail: playing }) => {
      record.classList.toggle('is-playing', playing);
      wave?.classList.toggle('is-playing', playing && !reduced);
    });
  }

  if (!wave) return;
  const bars = [...wave.querySelectorAll('.pd-wave__bars i')];
  const now = wave.querySelector('[data-pd-wave-now]');
  const total = parseInt(wave.querySelector('.pd-wave__time span:last-child')?.textContent, 10) * 60 || 60;
  const story = root.querySelector('.pd-story--vinyl') || root.querySelector('[data-pd-hero]');
  let lit = -1;
  ScrollTrigger.create({
    trigger: root.querySelector('[data-pd-hero]'),
    start: 'top top',
    endTrigger: story,
    end: 'bottom 70%',
    onUpdate: ({ progress }) => {
      const count = Math.round(progress * bars.length);
      if (count === lit) return;
      lit = count;
      bars.forEach((bar, i) => bar.classList.toggle('is-on', i < count));
      const seconds = Math.round(progress * total);
      if (now) now.textContent = `${String(Math.floor(seconds / 60)).padStart(2, '0')}:${String(seconds % 60).padStart(2, '0')}`;
    },
  });
}
