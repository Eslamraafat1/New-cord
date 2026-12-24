import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import SplitType from 'split-type';
import { afterLoader } from './afterLoader';

gsap.registerPlugin(ScrollTrigger);

/**
 * Cinematic scroll typography powered by SplitType.
 *
 * STRICT ARABIC RULE: Arabic is never split into `chars` — that breaks cursive
 * letter joins. This module only ever splits `words`, so Arabic typography
 * stays 100% connected in both directions.
 *
 * The reading highlight scrubs each word from opacity 0.18 -> 1.0 as the
 * reader scrolls through the paragraph. The 0.18 floor guarantees text is
 * always legible, so nothing can ever be left unreadable at opacity 0.
 */
// Masked line reveal: wraps each SplitType `.line` in an inner block so the line can
// clip (overflow: hidden) while the inner block carries the translateY reveal.
// Arabic-safe: lines/words only, never chars. One SplitType instance splits every
// target, because each instance forces a full layout when it restores the scroll.
function maskLines(els, lineClass) {
  let split;
  try {
    split = SplitType.create(els, { types: 'lines, words', lineClass });
  } catch {
    return false;
  }
  if (!split.lines || !split.lines.length) return false;
  split.lines.forEach((line) => {
    const inner = document.createElement('span');
    inner.className = 'reveal-line-inner';
    while (line.firstChild) inner.appendChild(line.firstChild);
    line.appendChild(inner);
  });
  return true;
}

/**
 * Sitewide masked heading reveal: every section heading and page-hero title
 * gets the same kinetic line-by-line entrance as the homepage hero, the
 * first time it scrolls into view. Page-hero titles are already in view at
 * load, so on a first visit the reveals start once the preloader has lifted
 * instead of playing out behind it.
 */
export function initHeadingReveal({ reduced, rtl }) {
  if (reduced || typeof SplitType !== 'function') return;

  const headings = [...document.querySelectorAll('.section-heading h2, .story-heading h2, .editorial-hero h1, .careers-hero h1, .studio-contact__header h1, .case-gallery__intro h2')]
    .filter((heading) => !heading.closest('.hero-slide') && !heading.dataset.revealDone && heading.getClientRects().length && heading.textContent.trim());
  if (!headings.length || !maskLines(headings, 'reveal-line')) return;

  const reveals = headings.map((heading) => {
    heading.dataset.revealDone = '1';
    return { heading, inners: [...heading.querySelectorAll('.reveal-line-inner')] };
  }).filter(({ inners }) => inners.length);

  afterLoader(() => {
    reveals.forEach(({ heading, inners }) => {
      gsap.fromTo(inners, { yPercent: 115, rotate: rtl ? -3 : 3 }, {
        yPercent: 0, rotate: 0, duration: 1, stagger: 0.08, ease: 'power4.out',
        scrollTrigger: { trigger: heading, start: 'top 88%', once: true },
      });
    });
  });
}

export function initTextChoreography({ reduced }) {
  if (reduced || typeof SplitType !== 'function') return;

  const candidates = [];

  // DB-driven story copy: split its paragraphs, or the block itself when it
  // renders as a bare text fragment.
  document.querySelectorAll('.story-copy').forEach((block) => {
    if (block.children.length) block.querySelectorAll('p').forEach((node) => candidates.push(node));
    else candidates.push(block);
  });

  // Editorial leads and pull-quotes that are not managed by other modules.
  document.querySelectorAll('.editorial-hero__lead, .story-heading__lead, .big-quote, .pull-quote').forEach((node) => candidates.push(node));

  // Every check runs before the split, and one SplitType instance handles all
  // targets: each instance restores the scroll position afterwards, which
  // forces a full layout, so splitting paragraph by paragraph thrashed it.
  const targets = [...new Set(candidates)].filter((el) => (
    el.offsetParent &&           // skip hidden language copies (display:none)
    !el.children.length &&       // skip markup-heavy copy; keep only pure text
    el.textContent.trim()
  ));
  if (!targets.length) return;

  try {
    SplitType.create(targets, { types: 'words', wordClass: 'reading-word' });
  } catch {
    return;
  }

  targets.forEach((el) => {
    const words = el.querySelectorAll('.reading-word');
    if (!words.length) return;

    gsap.fromTo(words, { opacity: 0.18 }, {
      opacity: 1,
      stagger: 0.06,
      ease: 'none',
      immediateRender: true,
      scrollTrigger: {
        trigger: el,
        start: 'top 82%',
        end: 'bottom 58%',
        scrub: 0.5,
        invalidateOnRefresh: true,
      },
    });
  });
}
