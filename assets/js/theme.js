(function(){
  const root = document.documentElement;
  const key = 'sitepro-theme';
  function apply(theme){ root.setAttribute('data-theme', theme); }
  const saved = localStorage.getItem(key) || 'dark';
  apply(saved);
  const btn = document.getElementById('themeToggle');
  if(btn){
    btn.addEventListener('click',()=>{
      const next = (root.getAttribute('data-theme')==='dark')?'light':'dark';
      apply(next); localStorage.setItem(key,next);
      // Atualizar ícone do tema
      const icon = btn.querySelector('.theme-icon');
      if (icon) {
        icon.textContent = next === 'dark' ? '🌙' : '☀️';
      }
    });
  }
})();

// Menu Mobile
document.addEventListener('DOMContentLoaded', function() {
  const mobileMenuToggle = document.getElementById('mobileMenuToggle');
  const mobileMenu = document.getElementById('mobileMenu');
  
  if (mobileMenuToggle && mobileMenu) {
    mobileMenuToggle.addEventListener('click', function() {
      mobileMenu.classList.toggle('show');
      
      // Animar hamburger
      const spans = mobileMenuToggle.querySelectorAll('span');
      spans.forEach((span, index) => {
        if (mobileMenu.classList.contains('show')) {
          if (index === 0) span.style.transform = 'rotate(45deg) translate(5px, 5px)';
          if (index === 1) span.style.opacity = '0';
          if (index === 2) span.style.transform = 'rotate(-45deg) translate(7px, -6px)';
        } else {
          span.style.transform = '';
          span.style.opacity = '';
        }
      });
    });
    
    // Fechar menu ao clicar fora
    document.addEventListener('click', function(event) {
      if (!mobileMenuToggle.contains(event.target) && !mobileMenu.contains(event.target)) {
        mobileMenu.classList.remove('show');
        const spans = mobileMenuToggle.querySelectorAll('span');
        spans.forEach(span => {
          span.style.transform = '';
          span.style.opacity = '';
        });
      }
    });
  }
  
  // Smooth page transitions
  const main = document.querySelector('main');
  if (main) {
    main.style.opacity = '0';
    main.style.transform = 'translateY(20px)';
    main.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
    
    setTimeout(() => {
      main.style.opacity = '1';
      main.style.transform = 'translateY(0)';
    }, 100);
  }
  
  // Add hover effects to navigation links
  const navLinks = document.querySelectorAll('.nav a');
  navLinks.forEach(link => {
    link.addEventListener('mouseenter', function() {
      this.style.transform = 'translateY(-2px)';
    });
    link.addEventListener('mouseleave', function() {
      this.style.transform = 'translateY(0)';
    });
  });
  
  // Add scroll animations
  const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -50px 0px'
  };
  
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.style.opacity = '1';
        entry.target.style.transform = 'translateY(0)';
      }
    });
  }, observerOptions);
  
  // Observe cards and sections
  const animatedElements = document.querySelectorAll('.card, .feature, .promo-item');
  animatedElements.forEach(el => {
    el.style.opacity = '0';
    el.style.transform = 'translateY(30px)';
    el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
    observer.observe(el);
  });
});
