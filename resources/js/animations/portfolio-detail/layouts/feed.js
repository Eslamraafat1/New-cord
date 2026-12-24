// SOCIAL: the story image pans and its progress bar fills as the hero scrolls
// away; the phone leans toward the pointer; a double tap likes the post.
export function feed({ root, gsap, ScrollTrigger, reduced, finePointer }) {
  const hero = root.querySelector('[data-pd-hero]');
  const pan = root.querySelector('[data-pd-pan]');
  const bar = root.querySelector('[data-pd-story-bar]');
  const phone = root.querySelector('[data-pd-phone]');

  if (hero && !reduced && (pan || bar)) {
    ScrollTrigger.create({
      trigger: hero,
      start: 'top top',
      end: 'bottom top',
      scrub: true,
      onUpdate: ({ progress }) => {
        pan?.style.setProperty('--pan', `${(progress * 100).toFixed(1)}%`);
        bar?.style.setProperty('--sp', (0.15 + progress * 0.85).toFixed(3));
      },
    });
  }

  if (phone && finePointer && !reduced) {
    gsap.set(phone, { transformPerspective: 1100 });
    const rx = gsap.quickTo(phone, 'rotationX', { duration: 0.7, ease: 'power3.out' });
    const ry = gsap.quickTo(phone, 'rotationY', { duration: 0.7, ease: 'power3.out' });
    hero.addEventListener('pointermove', (event) => {
      const box = hero.getBoundingClientRect();
      rx(((event.clientY - box.top) / box.height - 0.5) * -10);
      ry(((event.clientX - box.left) / box.width - 0.5) * 16);
    });
    hero.addEventListener('pointerleave', () => { rx(0); ry(0); });
  }

  // Likes: the button toggles; a double tap on the photo always likes.
  const likeButton = root.querySelector('[data-pd-like]');
  const area = root.querySelector('[data-pd-like-area]');
  const burst = area?.querySelector('.pd-post__burst');
  const pop = () => {
    if (!burst) return;
    burst.classList.remove('is-pop');
    void burst.offsetWidth;
    burst.classList.add('is-pop');
  };
  const setLiked = (liked) => {
    if (!likeButton) return;
    likeButton.setAttribute('aria-pressed', String(liked));
    likeButton.querySelector('i')?.classList.toggle('fas', liked);
    likeButton.querySelector('i')?.classList.toggle('far', !liked);
  };
  likeButton?.addEventListener('click', () => {
    const liked = likeButton.getAttribute('aria-pressed') !== 'true';
    setLiked(liked);
    if (liked) pop();
  });
  if (area) {
    let lastTap = 0;
    area.style.touchAction = 'manipulation';
    area.addEventListener('pointerup', () => {
      const now = performance.now();
      if (now - lastTap < 320) {
        setLiked(true);
        pop();
        lastTap = 0;
      } else {
        lastTap = now;
      }
    });
  }
}
