document.addEventListener('DOMContentLoaded', function() {
  const hamburger = document.querySelector('.header-hamburger');
  const navMenu = document.querySelector('.header-nav');
  if (hamburger && navMenu) {
    hamburger.addEventListener('click', function() {
      navMenu.classList.toggle('active');
      hamburger.classList.toggle('open');
    });
  }
});
