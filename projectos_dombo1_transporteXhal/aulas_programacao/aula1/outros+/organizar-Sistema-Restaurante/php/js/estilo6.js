
  document.addEventListener('DOMContentLoaded', function() {
    // Menu toggle premium
    const menuToggle = document.createElement('div');
    menuToggle.className = 'menu-toggle';
    menuToggle.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="3" y1="12" x2="21" y2="12"></line><line x1="3" y1="6" x2="21" y2="6"></line><line x1="3" y1="18" x2="21" y2="18"></line></svg>';
    document.querySelector('header').prepend(menuToggle);
    
    const overlay = document.createElement('div');
    overlay.className = 'overlay';
    document.body.appendChild(overlay);
    
    // Animação do menu toggle
    menuToggle.addEventListener('click', function() {
      this.classList.toggle('active');
      document.querySelector('aside').classList.toggle('active');
      document.querySelector('.overlay').classList.toggle('active');
      document.body.classList.toggle('no-scroll');
    });
    
    overlay.addEventListener('click', function() {
      document.querySelector('aside').classList.remove('active');
      document.querySelector('.menu-toggle').classList.remove('active');
      this.classList.remove('active');
      document.body.classList.remove('no-scroll');
    });
    
    // Efeito parallax suave
    const sections = document.querySelectorAll('section');
    window.addEventListener('scroll', function() {
      const scrollPosition = window.pageYOffset;
      
      sections.forEach(section => {
        const speed = parseFloat(section.getAttribute('data-speed')) || 0.2;
        const offset = scrollPosition * speed;
        section.style.transform = `translateY(${offset}px)`;
      });
    });
    
    // Intersection Observer para animações
    const animateOnScroll = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('animated');
        }
      });
    }, { threshold: 0.1 });
    
    document.querySelectorAll('section, .grid-item').forEach(el => {
      animateOnScroll.observe(el);
    });
    
    // Efeito de digitação no título
    const headerTitle = document.querySelector('header h1');
    if (headerTitle) {
      const text = headerTitle.textContent;
      headerTitle.textContent = '';
      
      let i = 0;
      const typingEffect = setInterval(() => {
        if (i < text.length) {
          headerTitle.textContent += text.charAt(i);
          i++;
        } else {
          clearInterval(typingEffect);
        }
      }, 100);
    }
  });
