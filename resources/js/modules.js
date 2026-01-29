/**
 * Module Scripts
 * 
 * This file contains all JavaScript functionality for the flexible content modules
 */

document.addEventListener('DOMContentLoaded', () => {
  initFAQ();
  initCounter();
  initMobileMenu();
  initGallerySlider();
  initTestimonialsSlider();
  initSmoothScroll();
  initLazyLoad();
});

/**
 * FAQ Accordion
 */
function initFAQ() {
  const faqContainers = document.querySelectorAll('.faq-container');
  
  faqContainers.forEach(container => {
    const allowMultiple = container.dataset.allowMultiple === 'true';
    const toggles = container.querySelectorAll('.faq-toggle');
    
    toggles.forEach(toggle => {
      toggle.addEventListener('click', () => {
        const item = toggle.closest('.faq-item');
        const content = item.querySelector('.faq-content');
        const icon = toggle.querySelector('.faq-icon');
        const isOpen = item.classList.contains('is-open');
        
        // Close others if not allowing multiple
        if (!allowMultiple && !isOpen) {
          container.querySelectorAll('.faq-item.is-open').forEach(openItem => {
            openItem.classList.remove('is-open');
            openItem.querySelector('.faq-content').classList.add('hidden');
            openItem.querySelector('.faq-icon').classList.remove('rotate-180');
            openItem.querySelector('.faq-toggle').setAttribute('aria-expanded', 'false');
          });
        }
        
        // Toggle current item
        item.classList.toggle('is-open');
        content.classList.toggle('hidden');
        icon.classList.toggle('rotate-180');
        toggle.setAttribute('aria-expanded', !isOpen);
      });
    });
  });
}

/**
 * Counter Animation
 */
function initCounter() {
  const counters = document.querySelectorAll('[data-counter]');
  
  if (!counters.length) return;
  
  const observerOptions = {
    threshold: 0.5,
    rootMargin: '0px'
  };
  
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        const el = entry.target;
        const target = parseInt(el.dataset.counter);
        const duration = 2000; // 2 seconds
        const start = 0;
        const startTime = performance.now();
        
        // Get original text to preserve suffix (like +, m², etc.)
        const originalText = el.textContent;
        const suffix = originalText.replace(/[\d.,]/g, '').trim();
        
        function updateCounter(currentTime) {
          const elapsed = currentTime - startTime;
          const progress = Math.min(elapsed / duration, 1);
          
          // Easing function (ease-out)
          const easeOut = 1 - Math.pow(1 - progress, 3);
          
          const current = Math.floor(start + (target - start) * easeOut);
          el.textContent = current.toLocaleString('de-DE') + (suffix ? ' ' + suffix : '');
          
          if (progress < 1) {
            requestAnimationFrame(updateCounter);
          }
        }
        
        requestAnimationFrame(updateCounter);
        observer.unobserve(el);
      }
    });
  }, observerOptions);
  
  counters.forEach(counter => observer.observe(counter));
}

/**
 * Mobile Menu Toggle
 */
function initMobileMenu() {
  const menuToggle = document.getElementById('menu-toggle');
  const mobileMenu = document.getElementById('mobile-menu');
  
  if (!menuToggle || !mobileMenu) return;
  
  menuToggle.addEventListener('click', () => {
    mobileMenu.classList.toggle('active');
    menuToggle.setAttribute('aria-expanded', 
      mobileMenu.classList.contains('active'));
    
    // Toggle hamburger animation if using hamburgers.css
    menuToggle.classList.toggle('is-active');
  });
  
  // Close on click outside
  document.addEventListener('click', (e) => {
    if (!menuToggle.contains(e.target) && !mobileMenu.contains(e.target)) {
      mobileMenu.classList.remove('active');
      menuToggle.classList.remove('is-active');
      menuToggle.setAttribute('aria-expanded', 'false');
    }
  });
  
  // Close on escape key
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && mobileMenu.classList.contains('active')) {
      mobileMenu.classList.remove('active');
      menuToggle.classList.remove('is-active');
      menuToggle.setAttribute('aria-expanded', 'false');
      menuToggle.focus();
    }
  });
}

/**
 * Gallery Slider (using Swiper)
 */
function initGallerySlider() {
  const sliders = document.querySelectorAll('.gallery-slider');
  
  if (!sliders.length || typeof Swiper === 'undefined') return;
  
  sliders.forEach(slider => {
    new Swiper(slider, {
      slidesPerView: 1,
      spaceBetween: 16,
      loop: true,
      navigation: {
        nextEl: slider.querySelector('.swiper-button-next'),
        prevEl: slider.querySelector('.swiper-button-prev'),
      },
      pagination: {
        el: slider.querySelector('.swiper-pagination'),
        clickable: true,
      },
      breakpoints: {
        640: {
          slidesPerView: 2,
        },
        1024: {
          slidesPerView: 3,
        },
      },
    });
  });
}

/**
 * Testimonials Slider (using Swiper)
 */
function initTestimonialsSlider() {
  const sliders = document.querySelectorAll('.testimonials-slider');
  
  if (!sliders.length || typeof Swiper === 'undefined') return;
  
  sliders.forEach(slider => {
    new Swiper(slider, {
      slidesPerView: 1,
      spaceBetween: 24,
      loop: true,
      autoplay: {
        delay: 5000,
        disableOnInteraction: false,
      },
      pagination: {
        el: slider.querySelector('.swiper-pagination'),
        clickable: true,
      },
      breakpoints: {
        768: {
          slidesPerView: 2,
        },
        1024: {
          slidesPerView: 3,
        },
      },
    });
  });
}

/**
 * Smooth Scroll for Anchor Links
 */
function initSmoothScroll() {
  document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function(e) {
      const href = this.getAttribute('href');
      
      if (href === '#') return;
      
      const target = document.querySelector(href);
      
      if (target) {
        e.preventDefault();
        
        const headerHeight = document.querySelector('.site-header')?.offsetHeight || 0;
        const targetPosition = target.getBoundingClientRect().top + window.pageYOffset - headerHeight;
        
        window.scrollTo({
          top: targetPosition,
          behavior: 'smooth'
        });
        
        // Update URL without scrolling
        history.pushState(null, null, href);
      }
    });
  });
}

/**
 * Lazy Load Images (native + fallback)
 */
function initLazyLoad() {
  // Use native lazy loading if supported
  if ('loading' in HTMLImageElement.prototype) {
    const lazyImages = document.querySelectorAll('img[loading="lazy"]');
    lazyImages.forEach(img => {
      if (img.dataset.src) {
        img.src = img.dataset.src;
      }
    });
  } else {
    // Fallback for older browsers using IntersectionObserver
    const lazyImages = document.querySelectorAll('img[data-src]');
    
    if (!lazyImages.length) return;
    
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
    
    lazyImages.forEach(img => imageObserver.observe(img));
  }
}

/**
 * Contact Form Handler (for native form)
 */
function initContactForm() {
  const forms = document.querySelectorAll('.contact-form-native');
  
  forms.forEach(form => {
    form.addEventListener('submit', async (e) => {
      e.preventDefault();
      
      const formData = new FormData(form);
      const messagesEl = form.querySelector('.form-messages');
      const submitBtn = form.querySelector('button[type="submit"]');
      
      // Honeypot check
      if (formData.get('website')) {
        return;
      }
      
      // Show loading state
      form.classList.add('is-loading');
      submitBtn.disabled = true;
      
      try {
        const response = await fetch(form.action, {
          method: 'POST',
          body: formData,
        });
        
        const data = await response.json();
        
        messagesEl.classList.remove('hidden', 'success', 'error');
        
        if (data.success) {
          messagesEl.classList.add('success');
          messagesEl.textContent = 'Vielen Dank! Ihre Nachricht wurde erfolgreich gesendet.';
          form.reset();
        } else {
          messagesEl.classList.add('error');
          messagesEl.textContent = data.message || 'Ein Fehler ist aufgetreten. Bitte versuchen Sie es erneut.';
        }
      } catch (error) {
        messagesEl.classList.remove('hidden');
        messagesEl.classList.add('error');
        messagesEl.textContent = 'Ein Fehler ist aufgetreten. Bitte versuchen Sie es erneut.';
      } finally {
        form.classList.remove('is-loading');
        submitBtn.disabled = false;
      }
    });
  });
}

/**
 * Header Scroll Effect
 */
function initHeaderScroll() {
  const header = document.querySelector('.site-header');
  
  if (!header) return;
  
  let lastScroll = 0;
  
  window.addEventListener('scroll', () => {
    const currentScroll = window.pageYOffset;
    
    if (currentScroll > 50) {
      header.classList.add('site-header--scrolled');
    } else {
      header.classList.remove('site-header--scrolled');
    }
    
    lastScroll = currentScroll;
  });
}

// Initialize header scroll on load
initHeaderScroll();

// Initialize contact form
initContactForm();

/**
 * Dynamic Viewport Height (for mobile browsers)
 */
function setViewportHeight() {
  const vh = window.innerHeight * 0.01;
  document.documentElement.style.setProperty('--vh', `${vh}px`);
}

setViewportHeight();
window.addEventListener('resize', setViewportHeight);
