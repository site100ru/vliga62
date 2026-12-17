/**
 * Анимация текста главного слайдера.
 * Перезапускаем анимацию входящего слайда в начале перехода (slide.bs.carousel),
 * а не после него — иначе заголовок появляется с большой задержкой.
 */
document.addEventListener('DOMContentLoaded', function () {
  const carousel = document.querySelector('#carouselMain');
  if (!carousel) return;

  const SEL = '.carousel-center-image, .carousel-title, .carousel-text, .carousel-buttons';

  carousel.addEventListener('slide.bs.carousel', function (e) {
    if (!e.relatedTarget) return;
    e.relatedTarget.querySelectorAll(SEL).forEach(function (el) {
      el.classList.remove('animate-up');
      void el.offsetWidth;
      el.classList.add('animate-up');
    });
  });
});
