(function () {
  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const body = document.body;

  function addClass(el, className) {
    if (el) {
      el.classList.add(className);
    }
  }

  function insertAfter(referenceNode, newNode) {
    referenceNode.parentNode.insertBefore(newNode, referenceNode.nextSibling);
  }

  function createElement(tag, className, innerHTML) {
    const el = document.createElement(tag);
    if (className) el.className = className;
    if (innerHTML) el.innerHTML = innerHTML;
    return el;
  }

  function setupPreloader() {
    const preloader = createElement('div', 'site-preloader', '<div class="preloader-shell"><div class="preloader-label">booting interface</div><div class="preloader-bar"><span></span></div></div>');
    body.appendChild(preloader);

    window.addEventListener('load', () => {
      window.setTimeout(() => {
        preloader.classList.add('is-hidden');
        window.setTimeout(() => preloader.remove(), 600);
      }, reduceMotion ? 200 : 800);
    });
  }

  function setupScrollProgress() {
    const progress = createElement('div', 'scroll-progress');
    body.appendChild(progress);

    const onScroll = () => {
      const height = document.documentElement.scrollHeight - window.innerHeight;
      const progressValue = height > 0 ? (window.scrollY / height) * 100 : 0;
      progress.style.transform = `scaleX(${Math.min(1, Math.max(0, progressValue / 100))})`;
    };

    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
  }

  function setupBackToTop() {
    const button = createElement('button', 'back-to-top', '<i class="bi bi-arrow-up"></i>');
    button.type = 'button';
    button.setAttribute('aria-label', 'Back to top');
    body.appendChild(button);

    const toggle = () => {
      if (window.scrollY > 500) {
        button.classList.add('is-visible');
      } else {
        button.classList.remove('is-visible');
      }
    };

    button.addEventListener('click', () => {
      window.scrollTo({ top: 0, behavior: reduceMotion ? 'auto' : 'smooth' });
    });

    window.addEventListener('scroll', toggle, { passive: true });
    toggle();
  }

  function setupAmbientEffects() {
    const scanline = createElement('div', 'site-scanlines');
    body.appendChild(scanline);

    const marquee = createElement('div', 'site-marquee', '<div class="marquee-track"><span>HTML</span><span>CSS</span><span>PHP</span><span>UI</span><span>UX</span><span>JavaScript</span><span>Bootstrap</span><span>Accessibility</span><span>Terminal</span><span>Retro</span></div>');
    body.appendChild(marquee);
  }

  function setupRevealAnimations() {
    const revealTargets = document.querySelectorAll('.hero, .section-title, .page-banner, .card, .feature-card, .course-card, .value-card, .resource-card, .notice-card, .gallery-grid img, .site-footer, .carousel');
    revealTargets.forEach((element, index) => {
      element.classList.add('reveal');
      element.setAttribute('data-reveal-index', index);
    });

    const staggerContainers = document.querySelectorAll('.resource-grid, .course-grid, .value-grid, .gallery-grid, .notice-grid, .feature-grid');
    staggerContainers.forEach((container) => {
      const items = container.querySelectorAll(':scope > .col, :scope > .col-lg-6');
      items.forEach((item, index) => {
        item.classList.add('reveal-item');
        item.setAttribute('data-stagger-index', index);
      });
    });

    const observer = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (!entry.isIntersecting) return;
        const target = entry.target;
        const delay = Number(target.getAttribute('data-stagger-index') || 0) * 80;
        window.setTimeout(() => {
          target.classList.add('is-visible');
        }, reduceMotion ? 0 : delay);
        observer.unobserve(target);
      });
    }, { threshold: 0.16 });

    document.querySelectorAll('.reveal, .reveal-item').forEach((element) => observer.observe(element));
  }

  function setupCounters() {
    const counterElements = document.querySelectorAll('[data-counter]');
    if (!counterElements.length) return;

    const observer = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (!entry.isIntersecting) return;
        const element = entry.target;
        const targetValue = Number(element.getAttribute('data-counter'));
        const duration = reduceMotion ? 0 : 900;
        const startTime = performance.now();
        const startValue = 0;

        const tick = (now) => {
          const progress = Math.min(1, (now - startTime) / duration);
          const eased = 1 - Math.pow(1 - progress, 3);
          const currentValue = Math.round(startValue + (targetValue - startValue) * eased);
          const suffix = element.getAttribute('data-counter-suffix') || '';
          element.textContent = currentValue + suffix;
          if (progress < 1) {
            requestAnimationFrame(tick);
          }
        };

        requestAnimationFrame(tick);
        observer.unobserve(element);
      });
    }, { threshold: 0.7 });

    counterElements.forEach((element) => observer.observe(element));
  }

  function setupAccordion() {
    const items = document.querySelectorAll('.accordion-item, .faq-item');
    items.forEach((item) => {
      const button = item.querySelector('.accordion-question, .faq-question');
      const content = item.querySelector('.accordion-answer, .faq-answer');
      if (!button || !content) return;

      button.addEventListener('click', () => {
        const isOpen = item.classList.contains('is-open');
        items.forEach((otherItem) => {
          otherItem.classList.remove('is-open');
          const otherContent = otherItem.querySelector('.accordion-answer, .faq-answer');
          if (otherContent) {
            otherContent.style.maxHeight = null;
          }
        });

        if (!isOpen) {
          item.classList.add('is-open');
          content.style.maxHeight = content.scrollHeight + 'px';
        }
      });
    });
  }

  function setupMobileNav() {
    const toggler = document.querySelector('.navbar-toggler');
    const collapse = document.querySelector('.navbar-collapse');
    if (!toggler || !collapse) return;

    const overlay = createElement('div', 'nav-overlay');
    body.appendChild(overlay);

    toggler.addEventListener('click', () => {
      const isOpen = collapse.classList.contains('show');
      body.classList.toggle('nav-open', !isOpen);
      overlay.classList.toggle('is-visible', !isOpen);
      if (!isOpen) {
        collapse.classList.add('show');
      } else {
        collapse.classList.remove('show');
      }
    });

    overlay.addEventListener('click', () => {
      body.classList.remove('nav-open');
      overlay.classList.remove('is-visible');
      collapse.classList.remove('show');
    });
  }

  function setupHeroTerminal() {
    const hero = document.querySelector('.hero');
    if (!hero) return;

    const copyBlock = hero.querySelector('.col-lg-6');
    const imageBlock = hero.querySelector('.hero-image');
    if (copyBlock) copyBlock.classList.add('hero-copy');
    if (imageBlock) imageBlock.classList.add('hero-visual');

    const container = hero.querySelector('.container');
    if (!container) return;

    const terminal = createElement('div', 'terminal-window', [
      '<div class="terminal-topbar">',
      '<span class="terminal-dot"></span><span class="terminal-dot"></span><span class="terminal-dot"></span>',
      '</div>',
      '<div class="terminal-body">',
      '<div class="terminal-line"><span class="prompt">$</span><span class="typed-text" data-line="0"></span><span class="cursor"></span></div>',
      '<div class="terminal-line"><span class="prompt">$</span><span class="typed-text" data-line="1"></span><span class="cursor"></span></div>',
      '<div class="terminal-line"><span class="prompt">$</span><span class="typed-text" data-line="2"></span><span class="cursor"></span></div>',
      '</div>'
    ].join(''));

    container.insertBefore(terminal, container.firstChild);

    const lines = ['initializing site.exe', 'loading modules ... [OK]', 'rendering ui ...'];
    const lineEls = Array.from(terminal.querySelectorAll('.typed-text'));
    const cursor = terminal.querySelector('.cursor');

    if (reduceMotion) {
      lineEls.forEach((lineEl, index) => {
        lineEl.textContent = lines[index];
      });
      cursor.remove();
      hero.classList.add('is-booted');
      hero.querySelectorAll('.hero-copy > *, .hero-visual').forEach((item, index) => {
        item.classList.add('hero-in');
      });
      return;
    }

    let lineIndex = 0;
    let charIndex = 0;
    let timer;

    const type = () => {
      const currentLine = lines[lineIndex];
      if (!currentLine) {
        hero.classList.add('is-booted');
        hero.querySelectorAll('.hero-copy > *, .hero-visual').forEach((item, index) => {
          window.setTimeout(() => item.classList.add('hero-in'), 120 + index * 180);
        });
        return;
      }

      const activeLine = lineEls[lineIndex];
      if (charIndex < currentLine.length) {
        activeLine.textContent += currentLine.charAt(charIndex);
        charIndex += 1;
        timer = window.setTimeout(type, 35);
      } else {
        lineIndex += 1;
        charIndex = 0;
        timer = window.setTimeout(type, 240);
      }
    };

    timer = window.setTimeout(type, 280);
    window.setTimeout(() => {
      hero.classList.add('is-booted');
      hero.querySelectorAll('.hero-copy > *, .hero-visual').forEach((item, index) => {
        window.setTimeout(() => item.classList.add('hero-in'), 120 + index * 180);
      });
    }, 280 + lines.join('').length * 35 + lines.length * 240 + 700);
  }

  document.addEventListener('DOMContentLoaded', () => {
    setupPreloader();
    setupScrollProgress();
    setupBackToTop();
    setupAmbientEffects();
    setupRevealAnimations();
    setupCounters();
    setupAccordion();
    setupMobileNav();
    setupHeroTerminal();
  });
})();
