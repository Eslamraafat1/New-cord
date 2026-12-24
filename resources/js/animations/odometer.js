import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

// Slot-machine counters: every digit becomes a reel that spins past a full
// turn before landing on its real value. The reels are decorative
// (aria-hidden); screen readers get the real value from a visually hidden copy.
export function initOdometer({ reduced }) {
  document.querySelectorAll('[data-odometer]').forEach((node) => {
    if (node.dataset.odometerReady) return;
    node.dataset.odometerReady = '1';
    const raw = node.textContent.trim();
    const text = /^\d{4,}$/.test(raw) ? Number(raw).toLocaleString('en-US') : raw;
    node.removeAttribute('aria-label');
    if (reduced || !/\d/.test(text)) { node.textContent = text; return; }

    node.textContent = '';
    node.classList.add('odo');
    const spoken = document.createElement('span');
    spoken.className = 'sr-only';
    spoken.textContent = text;
    node.appendChild(spoken);
    const reels = [];
    [...text].forEach((ch) => {
      if (!/\d/.test(ch)) {
        const s = document.createElement('span');
        s.className = 'odo__sep';
        s.setAttribute('aria-hidden', 'true');
        s.textContent = ch;
        node.appendChild(s);
        return;
      }
      const cell = document.createElement('span');
      cell.className = 'odo__cell';
      cell.setAttribute('aria-hidden', 'true');
      const reel = document.createElement('span');
      reel.className = 'odo__reel';
      reel.textContent = '01234567890123456789'.split('').join('\n');
      cell.appendChild(reel);
      node.appendChild(cell);
      reels.push({ reel, digit: Number(ch) });
    });

    gsap.set(reels.map((r) => r.reel), { yPercent: 0 });
    ScrollTrigger.create({
      trigger: node,
      start: 'top 85%',
      once: true,
      onEnter: () => {
        reels.forEach(({ reel, digit }, i) => {
          gsap.to(reel, {
            yPercent: -((10 + digit) / 20) * 100,
            duration: 1.6 + (reels.length - i) * 0.18,
            ease: 'expo.out',
            delay: 0.1 + i * 0.05,
          });
        });
      },
    });
  });
}
