 // Menu toggle para mobile
  document.addEventListener('DOMContentLoaded', function() {
    const menuToggle = document.createElement('div');
    menuToggle.className = 'menu-toggle';
    menuToggle.innerHTML = '☰';
    document.querySelector('header').prepend(menuToggle);
    
    const overlay = document.createElement('div');
    overlay.className = 'overlay';
    document.body.appendChild(overlay);
    
    menuToggle.addEventListener('click', function() {
      document.querySelector('aside').classList.toggle('active');
      document.querySelector('.overlay').classList.toggle('active');
    });
    
    overlay.addEventListener('click', function() {
      document.querySelector('aside').classList.remove('active');
      this.classList.remove('active');
    });
    
    // Anima os itens do grid quando entram na viewport
    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('animate');
        }
      });
    }, { threshold: 0.1 });
    
    document.querySelectorAll('.grid-item').forEach(item => {
      observer.observe(item);
    });
  });