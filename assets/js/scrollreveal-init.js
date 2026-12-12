/**
 * ScrollReveal: Анимации для заголовков и секций
 *
 * Анимация:
 * - Заголовки секций (.section-title h3)
 * - Изображения под заголовками (.section-title img)
 */

document.addEventListener('DOMContentLoaded', function () {
  const sr = ScrollReveal({
    distance: '40px',
    duration: 800,
    easing: 'ease-out',
    reset: false,
  });

  // Анимация заголовков
  sr.reveal('.hero-section h1', {
    origin: 'bottom',
    delay: 200,
  });

  // Анимация заголовков
  sr.reveal('.section-title h3', {
    origin: 'bottom',
    delay: 200,
  });

  // Анимация изображений под заголовком
  sr.reveal('.section-title img', {
    origin: 'bottom',
    delay: 400,
  });

  sr.reveal('.section-title h2', { origin: 'bottom', delay: 200 });
  sr.reveal('.title-points', { origin: 'bottom', delay: 400 });
  sr.reveal('.reveal-card', { origin: 'bottom', distance: '30px', interval: 100 });
  sr.reveal('.reveal-up', { origin: 'bottom', delay: 200 });
  sr.reveal('.section-works .work-item', { origin: 'bottom', distance: '30px', interval: 100 });
  sr.reveal('.section-advantages .section-content-grid > div', { origin: 'bottom', distance: '30px', interval: 100 });

  // Анимация заголовков
  sr.reveal('.section-director-name', {
    origin: 'bottom',
    delay: 200,
  });

  // Анимация заголовков
  sr.reveal('.section-director-position', {
    origin: 'bottom',
    delay: 300,
  });

  // Анимация изображений под заголовком
  sr.reveal('.section-director-points', {
    origin: 'bottom',
    delay: 400,
  });
});