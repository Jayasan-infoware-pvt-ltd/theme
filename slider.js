(function () {
  const wraps = document.querySelectorAll('[data-slider]');
  wraps.forEach((wrap) => {
    const slides = wrap.querySelectorAll('.slide');
    if (slides.length < 2) return;

    let i = 0;
    const show = (nextIndex) => {
      slides[i].classList.remove('active');
      i = (nextIndex + slides.length) % slides.length;
      slides[i].classList.add('active');
    };

    const prevBtn = wrap.querySelector('[data-prev]');
    const nextBtn = wrap.querySelector('[data-next]');
    if (prevBtn) prevBtn.addEventListener('click', () => show(i - 1));
    if (nextBtn) nextBtn.addEventListener('click', () => show(i + 1));

    setInterval(() => show(i + 1), 4200);
  });
})();
