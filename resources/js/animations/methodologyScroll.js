import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

// Phones and tablets: the steps become a vertical timeline. A copper cord fills
// along the inline-start edge as you read, each step's numbered node lights up
// when it reaches the reading line, its image settles from a slight zoom and its
// copy slides in. Hiding is class-based, so the global opacity safety net cannot
// strand or flash anything.
function initTimeline(stage, { reduced }) {
  const holder = stage.querySelector('.about-stage-inner') || stage;
  const steps = [...holder.querySelectorAll(':scope > .method')];
  if (steps.length < 2) return;
  steps.forEach((step, i) => {
    const node = document.createElement('span');
    node.className = 'method__node';
    node.setAttribute('aria-hidden', 'true');
    node.textContent = String(i + 1).padStart(2, '0');
    step.prepend(node);
  });
  stage.classList.add('is-timeline');
  if (reduced) {
    holder.style.setProperty('--m-p', '1');
    steps.forEach((step) => step.classList.add('is-in', 'is-past'));
    return;
  }
  ScrollTrigger.create({
    trigger: holder, start: 'top 60%', end: 'bottom 60%',
    onUpdate: (self) => holder.style.setProperty('--m-p', self.progress.toFixed(4)),
  });
  steps.forEach((step) => {
    ScrollTrigger.create({ trigger: step, start: 'top 86%', once: true, onEnter: () => step.classList.add('is-in') });
    ScrollTrigger.create({
      trigger: step, start: 'top 60%', end: 'bottom 60%',
      toggleClass: { targets: step, className: 'is-current' },
      onEnter: () => step.classList.add('is-past'),
      onLeaveBack: () => step.classList.remove('is-past'),
    });
    const visual = step.querySelector('.method__visual');
    const img = visual && visual.querySelector('img');
    if (img) gsap.fromTo(img, { scale: 1.16 }, { scale: 1, ease: 'none', scrollTrigger: { trigger: visual, start: 'top bottom', end: 'center 55%', scrub: true } });
  });
}

// Methodology steps become a pinned horizontal journey on desktop: vertical
// scroll drives the track sideways (right-to-left reading order in Arabic),
// with a live step counter, progress rail and per-step image parallax.
export function initMethodologyScroll({ reduced, rtl }) {
  const stage = document.querySelector('.method-stage');
  if (!stage) return;
  if (!window.matchMedia('(min-width: 1000px)').matches) {
    initTimeline(stage, { reduced });
    return;
  }
  if (reduced) return;
  const holder = stage.querySelector('.about-stage-inner') || stage;
  const steps = [...holder.querySelectorAll(':scope > .method')];
  if (steps.length < 2) return;

  const track = document.createElement('div');
  track.className = 'method-track';
  steps.forEach((step, i) => {
    const ghost = document.createElement('span');
    ghost.className = 'method__ghost';
    ghost.setAttribute('aria-hidden', 'true');
    ghost.textContent = String(i + 1).padStart(2, '0');
    step.prepend(ghost);
    track.appendChild(step);
  });
  holder.appendChild(track);

  const hud = document.createElement('div');
  hud.className = 'method-hud';
  hud.setAttribute('aria-hidden', 'true');
  hud.innerHTML = `<span class="method-hud__count"><b>01</b> / ${String(steps.length).padStart(2, '0')}</span><span class="method-hud__rail"><i></i></span><span class="method-hud__hint">${rtl ? 'مرّر لاستكشاف الخطوات' : 'SCROLL TO MOVE THROUGH THE STEPS'}</span>`;
  stage.appendChild(hud);
  stage.classList.add('is-horizontal');

  const count = hud.querySelector('b');
  const rail = hud.querySelector('i');
  const distance = () => Math.max(0, track.scrollWidth - stage.clientWidth);

  const tween = gsap.to(track, {
    x: () => (rtl ? distance() : -distance()),
    ease: 'none',
    scrollTrigger: {
      trigger: stage,
      start: 'top top',
      end: () => '+=' + distance(),
      pin: true,
      scrub: 0.7,
      invalidateOnRefresh: true,
      anticipatePin: 1,
      onUpdate: (self) => {
        gsap.set(rail, { scaleX: self.progress });
        const index = Math.min(steps.length, Math.round(self.progress * (steps.length - 1)) + 1);
        count.textContent = String(index).padStart(2, '0');
      },
    },
  });

  steps.forEach((step) => {
    const img = step.querySelector('.method__visual img');
    const ghost = step.querySelector('.method__ghost');
    const trig = { trigger: step, containerAnimation: tween, start: rtl ? 'right left' : 'left right', end: rtl ? 'left right' : 'right left', scrub: true};
    if (img) gsap.fromTo(img, { xPercent: rtl ? 8 : -8, scale: 1.18 }, { xPercent: rtl ? -8 : 8, scale: 1.18, ease: 'none', scrollTrigger: trig });
    if (ghost) gsap.fromTo(ghost, { xPercent: rtl ? -30 : 30 }, { xPercent: rtl ? 30 : -30, ease: 'none', scrollTrigger: { ...trig } });
    gsap.from(step.querySelector('.method__body'), {
      autoAlpha: 0, y: 60, duration: 0.9, ease: 'power3.out',
      scrollTrigger: { trigger: step, containerAnimation: tween, start: rtl ? 'right 25%' : 'left 75%', toggleActions: 'play none none reverse'},
    });
  });
}
