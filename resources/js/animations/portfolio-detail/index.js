import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import { createViewer, initCopyLinks, initEntrances, initViewerTriggers, pauseOffscreen, refreshOnImages } from './core';
import { feed } from './layouts/feed';
import { billboard } from './layouts/billboard';
import { seo } from './layouts/seo';
import { browser } from './layouts/browser';
import { devices } from './layouts/devices';
import { wall } from './layouts/wall';
import { cinema } from './layouts/cinema';
import { vinyl } from './layouts/vinyl';
import { split } from './layouts/split';

gsap.registerPlugin(ScrollTrigger);

const LAYOUTS = { feed, billboard, index: seo, browser, devices, wall, cinema, vinyl, split };

export function runPortfolioDetail(root, { reduced, rtl, finePointer, isMobile }) {
  const viewer = createViewer(rtl);
  const ctx = { root, gsap, ScrollTrigger, viewer, reduced, rtl, finePointer, isMobile };

  initEntrances(root, reduced);
  initCopyLinks(root);
  initViewerTriggers(root, viewer, rtl);
  pauseOffscreen(root);

  // Video buttons open the shared player; layouts can react to open/close.
  root.querySelectorAll('[data-pd-video]').forEach((button) => {
    button.addEventListener('click', () => {
      root.dispatchEvent(new CustomEvent('pd:video', { detail: true }));
      viewer.video(button.dataset.pdVideo, {
        vertical: button.dataset.pdVertical === '1',
        title: button.dataset.pdTitle,
        onClose: () => root.dispatchEvent(new CustomEvent('pd:video', { detail: false })),
      });
    });
  });

  LAYOUTS[root.dataset.pd]?.(ctx);
  refreshOnImages(root, ScrollTrigger);
  ScrollTrigger.refresh();
}
