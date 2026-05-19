document.addEventListener('DOMContentLoaded', () => {
  const modal = document.querySelector('.age-modal');
  const enterBtn = document.querySelector('[data-age-enter]');
  const exitBtn = document.querySelector('[data-age-exit]');

  if (modal && localStorage.getItem('lbv_age_ok') === '1') modal.style.display = 'none';
  if (enterBtn) enterBtn.addEventListener('click', () => { localStorage.setItem('lbv_age_ok','1'); modal.style.display = 'none'; });
  if (exitBtn) exitBtn.addEventListener('click', () => { window.location.href = 'https://www.google.com'; });

  const menuBtn = document.querySelector('.mobile-menu');
  const nav = document.querySelector('.nav');
  if (menuBtn && nav) menuBtn.addEventListener('click', () => nav.classList.toggle('open'));

  const coverSlider = document.querySelector('[data-cover-slider]');
  if (coverSlider) {
    const slides = coverSlider.querySelectorAll('.cover-slide');
    let coverIndex = 0;
    if (slides.length > 1) {
      setInterval(() => {
        slides[coverIndex].classList.remove('active');
        coverIndex = (coverIndex + 1) % slides.length;
        slides[coverIndex].classList.add('active');
      }, 4200);
    }
  }

  document.querySelectorAll('.slider').forEach(slider => {
    const slides = slider.querySelectorAll('.slide');
    const dotsBox = slider.parentElement.querySelector('.dots');
    let index = 0;
    if (!slides.length) return;
    slides[0].classList.add('active');
    slides.forEach((_, i) => {
      const dot = document.createElement('span');
      dot.className = 'dot' + (i === 0 ? ' active' : '');
      dot.addEventListener('click', () => show(i));
      if (dotsBox) dotsBox.appendChild(dot);
    });
    function show(i){
      slides[index].classList.remove('active');
      if (dotsBox) dotsBox.children[index].classList.remove('active');
      index = i;
      slides[index].classList.add('active');
      if (dotsBox) dotsBox.children[index].classList.add('active');
    }
    setInterval(() => show((index + 1) % slides.length), 3500);
  });
});

// Animacion al hacer scroll
document.addEventListener("DOMContentLoaded", () => {
  const items = document.querySelectorAll(
    ".card, .lbv-card, .perfil-card, .category-card, section, .search-box, .lbv-search"
  );

  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add("lbv-visible");
      }
    });
  }, {
    threshold: 0.12
  });

  items.forEach(item => {
    item.classList.add("lbv-hidden");
    observer.observe(item);
  });
});
