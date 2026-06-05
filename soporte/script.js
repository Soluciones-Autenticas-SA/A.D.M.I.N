function toggleMenu() {
  const hamburger = document.querySelector('.hamburger');
  const navMenu = document.querySelector('.nav-menu');
  
  // Alterna la clase active en ambos elementos
  hamburger.classList.toggle('active');
  navMenu.classList.toggle('active');
}
