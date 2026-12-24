/* Owl carousels still in use: the home hero slider (.owl-home) and the packages
   slider (.owl-packages). Loaded by the master layout only on those two pages. */
(function ($) {
  if (!$ || !$.fn.owlCarousel) return;
  var arrows = ["<i class='fas fa-arrow-left'></i>", "<i class='fas fa-arrow-right'></i>"];

  $('.owl-home').owlCarousel({ items: 1, stagePadding: 0, nav: true, navText: arrows });

  $('.owl-packages').owlCarousel({
    items: 1,
    margin: 0,
    rtl: document.documentElement.dir === 'rtl',
    autoplay: false,
    nav: true,
    dots: false,
    navText: arrows,
  });
})(window.jQuery);
