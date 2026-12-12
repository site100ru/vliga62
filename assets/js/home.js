document.addEventListener('DOMContentLoaded', function () {
  const carousel = document.querySelector('#carouselMain');
  if (!carousel) return;

  const SEL = '.carousel-center-image, .carousel-title, .carousel-text, .carousel-buttons';

  function animateSlide(slide) {
    if (!slide) return;
    carousel.querySelectorAll(SEL).forEach(function (el) {
      el.classList.remove('animate-up');
      el.style.opacity = 0;
    });
    slide.querySelectorAll(SEL).forEach(function (el) {
      void el.offsetWidth;
      el.classList.add('animate-up');
      el.style.opacity = 1;
    });
  }

  animateSlide(carousel.querySelector('.carousel-item.active'));
  carousel.addEventListener('slid.bs.carousel', function () {
    animateSlide(carousel.querySelector('.carousel-item.active'));
  });
});
