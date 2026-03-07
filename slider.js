(function () {
  const nav = document.getElementById('nav');
  const burger = document.getElementById('burger');
  if (burger && nav) {
    burger.addEventListener('click', () => nav.classList.toggle('open'));
  }

  const searchToggle = document.getElementById('searchToggle');
  const searchBar = document.getElementById('searchBar');
  const searchInput = document.getElementById('searchInput');
  const searchClose = document.getElementById('searchClose');
  const overlay = document.getElementById('searchOverlay');
  const overlayClose = document.getElementById('overlayClose');
  const isMobile = () => window.innerWidth <= 960;

  if (searchToggle && searchBar && overlay) {
    searchToggle.addEventListener('click', () => {
      if (isMobile()) {
        overlay.classList.add('open');
        const overlayInput = overlay.querySelector('input');
        if (overlayInput) overlayInput.focus();
      } else {
        const opened = searchBar.classList.toggle('open');
        if (opened && searchInput) searchInput.focus();
        if (!opened && searchInput) searchInput.value = '';
      }
    });
  }

  if (searchClose && searchBar && searchInput) {
    searchClose.addEventListener('click', () => {
      searchBar.classList.remove('open');
      searchInput.value = '';
    });
  }

  if (overlayClose && overlay) {
    overlayClose.addEventListener('click', () => overlay.classList.remove('open'));
  }

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
      if (searchBar) searchBar.classList.remove('open');
      if (overlay) overlay.classList.remove('open');
    }
  });

  const slidesEl = document.getElementById('slides');
  if (slidesEl) {
    const slideEls = slidesEl.querySelectorAll('.slide');
    const dotsWrap = document.getElementById('dots');
    const prog = document.getElementById('progress');
    const counterEl = document.getElementById('counterNum');
    const prev = document.getElementById('prev');
    const next = document.getElementById('next');
    let cur = 0;
    let timer;
    const total = slideEls.length;
    const pad = (n) => String(n).padStart(2, '0');

    slideEls.forEach((_, i) => {
      if (!dotsWrap) return;
      const d = document.createElement('button');
      d.className = 'dot' + (i === 0 ? ' active' : '');
      d.setAttribute('aria-label', 'Slide ' + (i + 1));
      d.addEventListener('click', () => goTo(i));
      dotsWrap.appendChild(d);
    });

    function goTo(idx) {
      if (!total) return;
      slideEls[cur].classList.remove('active');
      cur = (idx + total) % total;
      slideEls[cur].classList.add('active');
      slidesEl.style.transform = `translateX(-${cur * 100}%)`;

      if (dotsWrap) {
        dotsWrap.querySelectorAll('.dot').forEach((d, i) => d.classList.toggle('active', i === cur));
      }
      if (counterEl) counterEl.textContent = pad(cur + 1) + ' / ' + pad(total);
      if (prog) {
        prog.style.animation = 'none';
        void prog.offsetWidth;
        prog.style.animation = 'prog 5s linear infinite';
      }
      clearInterval(timer);
      timer = setInterval(() => goTo(cur + 1), 5000);
    }

    if (prev) prev.addEventListener('click', () => goTo(cur - 1));
    if (next) next.addEventListener('click', () => goTo(cur + 1));

    document.addEventListener('keydown', (e) => {
      if (e.key === 'ArrowLeft') goTo(cur - 1);
      if (e.key === 'ArrowRight') goTo(cur + 1);
    });

    let tx = 0;
    slidesEl.addEventListener('touchstart', (e) => {
      tx = e.touches[0].clientX;
    }, { passive: true });
    slidesEl.addEventListener('touchend', (e) => {
      const dx = e.changedTouches[0].clientX - tx;
      if (Math.abs(dx) > 50) goTo(cur + (dx < 0 ? 1 : -1));
    });

    goTo(0);
  }

  const hdr = document.getElementById('header');
  if (hdr) {
    window.addEventListener('scroll', () => {
      hdr.style.background = window.scrollY > 20 ? 'rgba(7,7,15,0.98)' : 'rgba(7,7,15,0.9)';
    }, { passive: true });
  }



  const loadMoreBtn = document.querySelector('[data-load-more]');
  const loadGrid = document.querySelector('[data-load-grid]');
  if (loadMoreBtn && loadGrid) {
    loadMoreBtn.addEventListener('click', () => {
      const batch = Number(loadMoreBtn.getAttribute('data-batch') || 3);
      const hiddenCards = Array.from(loadGrid.querySelectorAll('.is-hidden-post'));
      hiddenCards.slice(0, batch).forEach((card) => card.classList.remove('is-hidden-post'));

      if (loadGrid.querySelectorAll('.is-hidden-post').length === 0) {
        loadMoreBtn.setAttribute('disabled', 'disabled');
        const label = loadMoreBtn.querySelector('span');
        if (label) label.textContent = 'All Articles Loaded';
      }
    });
  }

  document.querySelectorAll('.main-nav a').forEach((link) => {
    if (!link.getAttribute('data-text')) {
      link.setAttribute('data-text', link.textContent.trim());
    }
  });
})();
