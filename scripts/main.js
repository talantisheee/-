document.addEventListener('DOMContentLoaded', function() {
  const burger = document.getElementById('burgerBtn');
  const nav = document.querySelector('.nav');
  const navClose = document.getElementById('navCloseBtn');
  burger.addEventListener('click', function() {
    nav.classList.toggle('open');
    burger.classList.toggle('active');
    document.body.classList.toggle('nav-open');
  });
  document.addEventListener('click', function(e) {
    if (!nav.contains(e.target) && !burger.contains(e.target)) {
      nav.classList.remove('open');
      burger.classList.remove('active');
      document.body.classList.remove('nav-open');
    }
  });
  // Добавьте обработчик для крестика
  navClose.addEventListener('click', function() {
    nav.classList.remove('open');
    burger.classList.remove('active');
    document.body.classList.remove('nav-open');
  });
});