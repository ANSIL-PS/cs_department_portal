// ===== ADVANCED 3D ANIMATIONS & INTERACTIONS =====
(function() {
  'use strict';

  // ===== PERFORMANCE MONITORING =====
  const isTouchDevice = navigator.maxTouchPoints > 0 || 'ontouchstart' in window || window.matchMedia('(hover: none)').matches;
  const performanceConfig = {
    isReducedMotion: window.matchMedia('(prefers-reduced-motion: reduce)').matches,
    isMobileDevice: /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent) || isTouchDevice,
    maxAnimationFrameRate: 60,
    enablePerformanceMode: window.innerWidth < 768 || (isTouchDevice && window.innerWidth < 1024)
  };

  document.documentElement.classList.toggle('is-touch', performanceConfig.isMobileDevice);
  document.documentElement.classList.toggle('reduced-motion', performanceConfig.isReducedMotion);

  // ===== MOBILE MENU FUNCTIONALITY =====
  function initMobileMenu() {
    // Revert: no custom mobile menu. Use Bootstrap's native collapse behavior.
    return;
  }

  // ===== CARD FLIP ANIMATION =====
  function initCardFlip() {
    if (performanceConfig.isMobileDevice || performanceConfig.enablePerformanceMode) return;

    const cards = document.querySelectorAll('.feature-card, .course-card, .value-card');
    
    cards.forEach(card => {
      const isTouch = performanceConfig.isMobileDevice;
      const flipTrigger = isTouch ? 'click' : 'click';

      // Double-click to flip on desktop, single click on mobile
      card.addEventListener(flipTrigger, (e) => {
        if (!isTouch) {
          // Desktop: Only flip if double-click
          if ((e.detail || 1) === 2) {
            card.classList.toggle('flipped');
          }
        } else {
          // Mobile: Single tap to flip
          card.classList.toggle('flipped');
          e.preventDefault();
        }
      });

      // Hover flip on desktop (optional - add to card data-flip attribute)
      if (!performanceConfig.isMobileDevice && !performanceConfig.isReducedMotion) {
        card.addEventListener('mouseenter', () => {
          if (card.dataset.autoFlip === 'true') {
            card.classList.add('flipped');
          }
        });

        card.addEventListener('mouseleave', () => {
          if (card.dataset.autoFlip === 'true') {
            card.classList.remove('flipped');
          }
        });
      }
    });
  }

  // ===== SCROLL-BASED 3D ANIMATIONS =====
  function initScrollAnimations() {
    const scrollElements = document.querySelectorAll(
      '.scroll-animate, .feature-card, .course-card, .resource-card, .value-card, .notice-card, .highlight-card, .section-title'
    );

    if (performanceConfig.isReducedMotion || performanceConfig.isMobileDevice || performanceConfig.enablePerformanceMode) {
      scrollElements.forEach(el => el.classList.add('visible'));
      return;
    }
    
    const scrollObserver = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('visible');
          // Unobserve after animation to save performance
          if (!performanceConfig.enablePerformanceMode) {
            scrollObserver.unobserve(entry.target);
          }
        }
      });
    }, {
      threshold: 0.1,
      rootMargin: '0px 0px -50px 0px'
    });

    scrollElements.forEach(el => {
      if (!performanceConfig.isReducedMotion) {
        scrollObserver.observe(el);
      } else {
        el.classList.add('visible');
      }
    });
  }

  // ===== PARALLAX SCROLL EFFECT =====
  function initParallaxScroll() {
    if (performanceConfig.isReducedMotion || performanceConfig.isMobileDevice) return;

    const parallaxElements = document.querySelectorAll('.scroll-parallax, .hero-grid, .hero-image, .hero-graphic');
    let ticking = false;

    function updateParallax() {
      const scrollY = window.scrollY;

      parallaxElements.forEach(el => {
        const rect = el.getBoundingClientRect();
        const offset = rect.top + scrollY;

        if (scrollY < offset + window.innerHeight && scrollY + window.innerHeight > offset) {
          const yPos = (scrollY - offset + window.innerHeight) * 0.2;
          if (el.classList.contains('hero-grid')) {
            el.style.transform = `translateY(${yPos * 0.05}px)`;
          } else {
            el.style.transform = `translateY(${yPos * 0.18}px)`;
          }
        }
      });

      ticking = false;
    }

    window.addEventListener('scroll', () => {
      if (!ticking) {
        window.requestAnimationFrame(updateParallax);
        ticking = true;
      }
    });
  }

  function initHeroPointerParallax() {
    const hero = document.querySelector('.hero');
    const computer = document.querySelector('.hero-computer');
    if (!hero || !computer || performanceConfig.isReducedMotion || performanceConfig.isMobileDevice) return;

    let targetX = 0;
    let targetY = 0;
    let currentX = 0;
    let currentY = 0;

    hero.addEventListener('mousemove', (e) => {
      const rect = hero.getBoundingClientRect();
      const x = (e.clientX - rect.left) / rect.width;
      const y = (e.clientY - rect.top) / rect.height;
      targetX = (x - 0.5) * 16;
      targetY = (y - 0.5) * 10;
    });

    hero.addEventListener('mouseleave', () => {
      targetX = 0;
      targetY = 0;
    });

    function animateHero() {
      currentX += (targetX - currentX) * 0.08;
      currentY += (targetY - currentY) * 0.08;
      computer.style.transform = `translateX(-50%) rotateX(${12 + currentY}deg) rotateY(${currentX}deg)`;
      requestAnimationFrame(animateHero);
    }

    animateHero();
  }

  function initHeroTyping() {
    const typingText = document.querySelector('.typing-text');
    // Enable typing unless user prefers reduced motion; allow on mobile devices
    if (!typingText || performanceConfig.isReducedMotion) return;

    let phrases = [];
    try {
      phrases = JSON.parse(typingText.dataset.typing || '[]');
    } catch (error) {
      phrases = [];
    }

    if (!phrases.length) return;

    let phraseIndex = 0;
    let charIndex = 0;
    let isDeleting = false;
    const typeSpeed = 320; // slower desktop typing
    const pauseDelay = 3200; // longer desktop pause at phrase end

    function typeLoop() {
      const currentPhrase = phrases[phraseIndex];
      typingText.textContent = currentPhrase.substring(0, charIndex);

      if (!isDeleting) {
        charIndex += 1;
        if (charIndex > currentPhrase.length) {
          isDeleting = true;
          setTimeout(typeLoop, pauseDelay);
          return;
        }
      } else {
        charIndex -= 1;
        if (charIndex === 0) {
          isDeleting = false;
          phraseIndex = (phraseIndex + 1) % phrases.length;
          setTimeout(typeLoop, 500);
          return;
        }
      }

      setTimeout(typeLoop, isDeleting ? typeSpeed / 2 : typeSpeed);
    }

    typeLoop();

    // Fallback: if typing didn't start (race or timeout), ensure first phrase is visible
    setTimeout(() => {
      if (!typingText.textContent || typingText.textContent.trim() === '') {
        typingText.textContent = phrases[0] || '';
      }
    }, 600);
  }

  // Mobile-optimized typing (runs when touch devices are detected)
  function initMobileTyping() {
    const typingText = document.querySelector('.typing-text');
    if (!typingText || performanceConfig.isReducedMotion) return;

    let phrases = [];
    try {
      phrases = JSON.parse(typingText.dataset.typing || '[]');
    } catch (e) {
      phrases = [];
    }
    if (!phrases.length) return;

    let phraseIndex = 0;
    let charIndex = 0;
    let isDeleting = false;
    const typeSpeed = 520; // slower mobile typing
    const pauseDelay = 3800; // longer mobile pause

    function loop() {
      const currentPhrase = phrases[phraseIndex];
      typingText.textContent = currentPhrase.substring(0, charIndex);

      if (!isDeleting) {
        charIndex += 1;
        if (charIndex > currentPhrase.length) {
          isDeleting = true;
          setTimeout(loop, pauseDelay);
          return;
        }
      } else {
        charIndex -= 1;
        if (charIndex === 0) {
          isDeleting = false;
          phraseIndex = (phraseIndex + 1) % phrases.length;
          setTimeout(loop, 500);
          return;
        }
      }

      setTimeout(loop, isDeleting ? typeSpeed / 2 : typeSpeed);
    }

    loop();
  }

  // ===== CARD TILT EFFECT (ADVANCED) =====
  function initAdvancedCardTilt() {
    if (performanceConfig.isMobileDevice || performanceConfig.isReducedMotion) return;

    const cards = document.querySelectorAll('.feature-card, .course-card, .value-card, .resource-card');
    
    cards.forEach(card => {
      let tiltX = 0;
      let tiltY = 0;
      let targetTiltX = 0;
      let targetTiltY = 0;

      card.addEventListener('mousemove', (e) => {
        const rect = card.getBoundingClientRect();
        const x = e.clientX - rect.left;
        const y = e.clientY - rect.top;
        
        targetTiltX = (y - rect.height / 2) / 20;
        targetTiltY = (rect.width / 2 - x) / 20;
      });

      card.addEventListener('mouseleave', () => {
        targetTiltX = 0;
        targetTiltY = 0;
      });

      function updateTilt() {
        tiltX += (targetTiltX - tiltX) * 0.1;
        tiltY += (targetTiltY - tiltY) * 0.1;

        if (Math.abs(tiltX) > 0.1 || Math.abs(tiltY) > 0.1) {
          card.style.transform = `rotateX(${tiltX}deg) rotateY(${tiltY}deg) translateY(-12px)`;
        }

        requestAnimationFrame(updateTilt);
      }

      updateTilt();
    });
  }

  // ===== TOUCH GESTURE SUPPORT =====
  function initTouchGestures() {
    if (performanceConfig.isMobileDevice || performanceConfig.enablePerformanceMode) return;

    const touchElements = document.querySelectorAll('.feature-card, .course-card, .gallery-grid img');
    let touchStartX = 0;
    let touchStartY = 0;

    touchElements.forEach(element => {
      element.addEventListener('touchstart', (e) => {
        touchStartX = e.touches[0].clientX;
        touchStartY = e.touches[0].clientY;
      }, false);

      element.addEventListener('touchend', (e) => {
        const touchEndX = e.changedTouches[0].clientX;
        const touchEndY = e.changedTouches[0].clientY;
        
        const diffX = touchEndX - touchStartX;
        const diffY = touchEndY - touchStartY;

        // Swipe detection (minimum 50px)
        if (Math.abs(diffX) > 50) {
          element.style.transform = `translateX(${diffX > 0 ? 10 : -10}px) scale(1.02)`;
          setTimeout(() => {
            element.style.transform = '';
          }, 200);
        }
      }, false);

      // Long press for flip
      let pressTimer;
      element.addEventListener('touchstart', () => {
        pressTimer = setTimeout(() => {
          element.classList.toggle('flipped');
        }, 500);
      });

      element.addEventListener('touchend', () => {
        clearTimeout(pressTimer);
      });
    });
  }

  // ===== RIPPLE EFFECT ON BUTTONS =====
  function addRippleStyles() {
    const style = document.createElement('style');
    style.textContent = `
      .btn {
        position: relative;
        overflow: hidden;
      }
      
      .ripple {
        position: absolute;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.5);
        transform: scale(0);
        animation: ripple-animation 0.6s ease-out;
        pointer-events: none;
      }
      
      @keyframes ripple-animation {
        to {
          transform: scale(4);
          opacity: 0;
        }
      }
    `;
    document.head.appendChild(style);
  }

  function addRippleEffect() {
    const buttons = document.querySelectorAll('.btn');
    
    buttons.forEach(button => {
      button.addEventListener('click', (e) => {
        if (performanceConfig.isReducedMotion) return;

        const rect = button.getBoundingClientRect();
        const size = Math.max(rect.width, rect.height);
        const x = e.clientX - rect.left - size / 2;
        const y = e.clientY - rect.top - size / 2;
        
        const ripple = document.createElement('span');
        ripple.style.width = ripple.style.height = size + 'px';
        ripple.style.left = x + 'px';
        ripple.style.top = y + 'px';
        ripple.classList.add('ripple');
        
        const existingRipple = button.querySelector('.ripple');
        if (existingRipple) existingRipple.remove();
        
        button.appendChild(ripple);
        
        setTimeout(() => ripple.remove(), 600);
      });
    });
  }

  // ===== SMOOTH SCROLL =====
  function initSmoothScroll() {
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
      // Skip anchors that are dropdown toggles or use Bootstrap's data-bs-toggle
      if (anchor.matches('[data-bs-toggle], .dropdown-toggle')) return;
      anchor.addEventListener('click', function (e) {
        // If this anchor is a JS-driven control, do nothing
        if (this.matches('[data-bs-toggle], .dropdown-toggle')) return;
        e.preventDefault();
        const href = this.getAttribute('href') || '';
        // If href is exactly '#' or empty, scroll to top
        if (href === '#' || href.trim() === '') {
          window.scrollTo({ top: 0, behavior: performanceConfig.isReducedMotion ? 'auto' : 'smooth' });
          return;
        }

        // Only query valid ID selectors (e.g. '#section')
        if (href.startsWith('#') && href.length > 1) {
          const target = document.querySelector(href);
          if (target) {
            target.scrollIntoView({ behavior: performanceConfig.isReducedMotion ? 'auto' : 'smooth', block: 'start' });
          }
        }
      });
    });
  }

  function initMobileDropdowns() {
    const toggles = document.querySelectorAll('.navbar .dropdown-toggle');
    if (!toggles.length) return;

    toggles.forEach(toggle => {
      if (window.innerWidth < 992) {
        toggle.removeAttribute('data-bs-toggle');
      }

      toggle.addEventListener('click', (e) => {
        if (window.innerWidth >= 992) return;

        e.preventDefault();
        e.stopPropagation();

        const parent = toggle.closest('.nav-item');
        const menu = parent?.querySelector('.dropdown-menu');
        if (!parent || !menu) return;

        const shouldOpen = !parent.classList.contains('open');
        document.querySelectorAll('.navbar .nav-item.dropdown.open').forEach(item => {
          if (item !== parent) {
            item.classList.remove('open');
            const siblingToggle = item.querySelector('.dropdown-toggle');
            siblingToggle?.setAttribute('aria-expanded', 'false');
            const siblingMenu = item.querySelector('.dropdown-menu');
            siblingMenu?.classList.remove('show');
            siblingMenu?.removeAttribute('style');
          }
        });

        parent.classList.toggle('open', shouldOpen);
        menu.classList.toggle('show', shouldOpen);
        menu.style.display = shouldOpen ? 'block' : '';
        toggle.setAttribute('aria-expanded', String(shouldOpen));
      });
    });

    document.addEventListener('click', (e) => {
      if (window.innerWidth >= 992) return;

      const openItems = document.querySelectorAll('.navbar .nav-item.dropdown.open');
      openItems.forEach(item => {
        if (!item.contains(e.target)) {
          item.classList.remove('open');
          const menu = item.querySelector('.dropdown-menu');
          menu?.classList.remove('show');
          menu?.removeAttribute('style');
          const toggle = item.querySelector('.dropdown-toggle');
          toggle?.setAttribute('aria-expanded', 'false');
        }
      });
    });
  }

  function initMobileNavSelection() {
    if (window.innerWidth >= 992) return;

    const navLinks = document.querySelectorAll('.navbar-nav .nav-link, .navbar-nav .dropdown-item');
    navLinks.forEach(link => {
      link.addEventListener('click', () => {
        if (link.classList.contains('dropdown-toggle')) return;

        const collapse = document.querySelector('#navbarNav');
        const toggle = document.querySelector('.mobile-menu-toggle');
        if (collapse?.classList.contains('show')) {
          collapse.classList.remove('show');
          toggle?.setAttribute('aria-expanded', 'false');
          toggle?.classList.remove('active');
        }
      });
    });
  }

  // ===== LAZY LOAD IMAGES =====
  function initLazyLoad() {
    const images = document.querySelectorAll('img[data-src]');
    
    const imageObserver = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          const img = entry.target;
          img.src = img.dataset.src;
          img.removeAttribute('data-src');
          imageObserver.unobserve(img);
        }
      });
    });

    images.forEach(img => imageObserver.observe(img));
  }

  // ===== PERFORMANCE MODE (MOBILE OPTIMIZATION) =====
  function initPerformanceMode() {
    if (performanceConfig.enablePerformanceMode) {
      // Disable expensive animations
      document.body.style.setProperty('--animation-duration', '0.3s');
      
      // Disable parallax
      const parallaxElements = document.querySelectorAll('.scroll-parallax, .hero::before, .hero-grid, .hero-image');
      parallaxElements.forEach(el => {
        el.style.animation = 'none';
        el.style.transform = 'none';
      });

      // Reduce animation complexity
      const animatedElements = document.querySelectorAll('[class*="animate"]');
      animatedElements.forEach(el => {
        el.style.animationDuration = '0.35s';
      });

      // Disable ripple effects for better performance
      const buttons = document.querySelectorAll('.btn');
      buttons.forEach(btn => {
        btn.style.pointerEvents = 'auto';
      });

      // Add reduced-motion class to body
      document.body.classList.add('performance-mode');
    }
  }

  // ===== NAVBAR SCROLL EFFECT =====
  function initNavbarScroll() {
    const navbar = document.querySelector('.navbar');
    if (!navbar) return;

    let lastScrollY = 0;
    let ticking = false;

    function updateNavbar() {
      const scrollY = window.scrollY;
      
      if (scrollY > 50) {
        navbar.style.boxShadow = '0 15px 40px rgba(11,59,115,0.3)';
      } else {
        navbar.style.boxShadow = '0 12px 35px rgba(11,59,115,0.2)';
      }

      lastScrollY = scrollY;
      ticking = false;
    }

    window.addEventListener('scroll', () => {
      if (!ticking) {
        window.requestAnimationFrame(updateNavbar);
        ticking = true;
      }
    });
  }

  // ===== COUNTER ANIMATION =====
  function animateCounters() {
    const counters = document.querySelectorAll('[data-count]');
    
    counters.forEach(counter => {
      const observer = new IntersectionObserver((entries) => {
        if (entries[0].isIntersecting) {
          const target = parseInt(counter.getAttribute('data-count'));
          let current = 0;
          const increment = target / 50;
          
          const updateCounter = () => {
            current += increment;
            if (current < target) {
              counter.textContent = Math.floor(current);
              requestAnimationFrame(updateCounter);
            } else {
              counter.textContent = target;
            }
          };
          
          if (!performanceConfig.isReducedMotion) {
            updateCounter();
          } else {
            counter.textContent = target;
          }
          
          observer.unobserve(counter);
        }
      });
      
      observer.observe(counter);
    });
  }

  // ===== KEYBOARD NAVIGATION =====
  function initKeyboardNav() {
    const buttons = document.querySelectorAll('a, button');
    
    buttons.forEach((button, index) => {
      button.addEventListener('keydown', (e) => {
        if (e.key === 'Enter' || e.key === ' ') {
          button.click();
        }
      });
    });
  }

  // ===== INITIALIZATION =====
  function init() {
    console.log('Initializing Advanced 3D Animations...');

    // Core functionality
    addRippleStyles();
    addRippleEffect();
    initMobileMenu();
    initMobileDropdowns();
    initMobileNavSelection();
    initCardFlip();
    initScrollAnimations();
    initSmoothScroll();
    initNavbarScroll();
    animateCounters();
    initKeyboardNav();
    initLazyLoad();

    // Performance-aware features for desktop
    if (!performanceConfig.isReducedMotion && !performanceConfig.isMobileDevice) {
      initParallaxScroll();
      initHeroPointerParallax();
      initHeroTyping();
      initAdvancedCardTilt();
    }

    // Mobile-specific features
    if (performanceConfig.isMobileDevice) {
      initTouchGestures();
      // Run a mobile-optimized typing animation with slower pacing
      initMobileTyping();
    }

    // Performance optimization
    initPerformanceMode();

    console.log('✓ All animations initialized!');
  }

  // Start when DOM is ready
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }

  // Handle reduced motion preference changes
  const motionQuery = window.matchMedia('(prefers-reduced-motion: reduce)');
  motionQuery.addEventListener('change', () => {
    console.log('Motion preference changed');
    window.location.reload();
  });

})();
