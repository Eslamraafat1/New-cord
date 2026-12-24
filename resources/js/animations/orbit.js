import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

const pad = (n) => String(n).padStart(2, '0');

// Homepage portfolio: projects mounted on a 3D ring that turns with scroll.
// The card facing the viewer is lit, its title is set huge behind the ring,
// and only its video plays. Small screens get a native swipe rail instead.
export function initOrbit({ reduced, rtl, finePointer }) {
  const section = document.querySelector('[data-orbit]');
  if (!section) return;
  const scene = section.querySelector('.orbit-scene');
  const ring = section.querySelector('[data-orbit-ring]');
  const cards = [...section.querySelectorAll('[data-orbit-card]')];
  const word = section.querySelector('[data-orbit-word]');
  const current = section.querySelector('[data-orbit-current]');
  const dial = section.querySelector('[data-orbit-dial]');
  const n = cards.length;
  if (!n) return;

  let front = 0;
  const setFront = (index) => {
    if (index === front) return;
    const forward = index > front;
    front = index;
    cards.forEach((card, i) => {
      card.classList.toggle('is-front', i === index);
      const video = card.querySelector('video');
      if (video) {
        if (i === index) video.play().catch(() => {});
        else video.pause();
      }
    });
    if (current) current.textContent = pad(index + 1);
    if (word) {
      gsap.timeline()
        .to(word, { yPercent: forward ? -60 : 60, opacity: 0, duration: 0.25, ease: 'power2.in' })
        .add(() => { word.textContent = cards[index].dataset.title || ''; })
        .fromTo(word, { yPercent: forward ? 60 : -60, opacity: 0 }, { yPercent: 0, opacity: 1, duration: 0.6, ease: 'expo.out' });
    }
  };

  if (reduced) {
    section.classList.add('is-static');
    return;
  }

  const mm = gsap.matchMedia();

  mm.add('(min-width: 1000px)', () => {
    section.classList.add('is-3d');
    const sign = rtl ? -1 : 1;
    const step = 360 / n;
    const state = { angle: 0 };
    let radius = 0;

    const layout = () => {
      const width = cards[0].offsetWidth;
      radius = Math.round((width / 2) / Math.tan(Math.PI / n) + width * 0.18);
      cards.forEach((card, i) => {
        card.style.transform = `rotateY(${i * step * sign}deg) translateZ(${radius}px)`;
      });
      render();
    };

    const render = () => {
      ring.style.transform = `translateZ(${-radius}px) rotateX(-7deg) rotateY(${state.angle}deg)`;
      cards.forEach((card, i) => {
        const rel = ((i * step * sign + state.angle) * Math.PI) / 180;
        const face = (Math.cos(rel) + 1) / 2;
        card.style.setProperty('--face', face.toFixed(3));
        card.style.zIndex = String(Math.round(face * 100));
      });
      const idx = ((Math.round((-state.angle * sign) / step) % n) + n) % n;
      setFront(idx);
    };

    layout();
    cards[0].querySelector('video')?.play().catch(() => {});
    window.addEventListener('resize', layout);

    const total = step * (n - 1);
    const tl = gsap.timeline({
      scrollTrigger: {
        trigger: section,
        start: 'top top',
        end: () => `+=${n * 42}%`,
        pin: section.querySelector('.orbit-stage'),
        scrub: 0.9,
        anticipatePin: 1,
        refreshPriority: -2,
        onUpdate: (self) => {
          if (dial) dial.style.transform = `rotate(${self.progress * 360}deg)`;
          section.style.setProperty('--orbit-progress', self.progress.toFixed(3));
        },
      },
    });
    tl.to(state, { angle: -total * sign, ease: 'none', duration: 1, onUpdate: render }, 0);
    if (word) tl.fromTo(section.querySelector('.orbit-backdrop'), { xPercent: 6 * sign }, { xPercent: -6 * sign, ease: 'none', duration: 1 }, 0);

    // Entrance: the ring spins in from the depth.
    gsap.from(scene, {
      scale: 0.55,
      rotationX: 28,
      opacity: 0,
      duration: 1.6,
      ease: 'expo.out',
      clearProps: 'opacity',
      scrollTrigger: { trigger: section, start: 'top 70%', once: true },
    });
    gsap.from(section.querySelector('.orbit-title'), {
      yPercent: 110, duration: 1.1, ease: 'expo.out',
      scrollTrigger: { trigger: section, start: 'top 70%', once: true },
    });

    // Pointer tilts the whole scene a few degrees.
    let onMove = null;
    if (finePointer) {
      const rx = gsap.quickTo(scene, 'rotationX', { duration: 1, ease: 'power3.out' });
      const ry = gsap.quickTo(scene, 'rotationY', { duration: 1, ease: 'power3.out' });
      onMove = (e) => {
        rx(((e.clientY / window.innerHeight) - 0.5) * -8);
        ry(((e.clientX / window.innerWidth) - 0.5) * 10);
      };
      section.addEventListener('pointermove', onMove);
    }

    // Clicking a side card turns the ring to it.
    const onClick = (e) => {
      const card = e.target.closest('[data-orbit-card]');
      if (!card) return;
      const i = Number(card.dataset.orbitCard);
      const st = tl.scrollTrigger;
      if (i === front || !st) return;
      const y = st.start + (st.end - st.start) * (i / Math.max(1, n - 1));
      if (window.cordLenis) window.cordLenis.scrollTo(y, { duration: 1.1 });
      else window.scrollTo({ top: y, behavior: 'smooth' });
    };
    ring.addEventListener('click', onClick);

    return () => {
      section.classList.remove('is-3d');
      window.removeEventListener('resize', layout);
      ring.removeEventListener('click', onClick);
      if (onMove) section.removeEventListener('pointermove', onMove);
      ring.style.transform = '';
      cards.forEach((card) => { card.style.transform = ''; card.style.zIndex = ''; card.style.removeProperty('--face'); });
    };
  });

  mm.add('(max-width: 999px)', () => {
    // Swipe rail: track which card is centred for the counter and videos.
    if (!('IntersectionObserver' in window)) return undefined;
    const io = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting && entry.intersectionRatio > 0.6) setFront(Number(entry.target.dataset.orbitCard));
      });
    }, { root: ring, threshold: [0.6] });
    cards.forEach((card) => io.observe(card));
    return () => io.disconnect();
  });
}
