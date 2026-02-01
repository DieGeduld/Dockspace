import.meta.glob([
  '../images/**',
  '../fonts/**',
]);

// Custom Form Handling
import Pristine from 'pristinejs';

const handleSubmit = (event, pristine) => {
    event.preventDefault();
    const form = event.target;

    const valid = pristine.validate(); // returns true or false

    if (!valid) {
        return;
    }

    const data = new FormData(form);
    data.append('action', 'submit_custom_contact_form'); // Ensure action is passed
    data.append('nonce', DockspaceAdmin.nonce); // Reuse nonce or create specific one
  
  const feedback = form.querySelector('.form-feedback');
  
  // Basic feedback
  if(feedback) {
     feedback.innerHTML = '<span class="text-primary animate-pulse">Sending...</span>';
     feedback.classList.remove('hidden', 'text-red-500', 'text-green-500');
     feedback.classList.remove('opacity-0');
  }

  fetch(DockspaceAdmin.ajaxUrl, {
      method: 'POST',
      body: data
  })
  .then(response => response.json())
  .then(res => {
      if(res.success) {
          if(feedback) {
              feedback.innerHTML = res.data.message;
              feedback.classList.add('text-green-600');
          }
          form.reset();
      } else {
          if(feedback) {
              feedback.innerHTML = res.data.message || 'Error sending message.';
              feedback.classList.add('text-red-500');
          }
      }
  })
  .catch(err => {
      console.error(err);
      if(feedback) {
          feedback.innerHTML = 'An unexpected error occurred.';
          feedback.classList.add('text-red-500');
      }
  });
};

// Bind to forms with class .custom-contact-form
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.custom-contact-form').forEach(form => {
        // Initialize Pristine
        const config = {
            classTo: 'form-group',
            errorClass: 'has-danger',
            successClass: 'has-success',
            errorTextParent: 'form-group',
            errorTextTag: 'div',
            errorTextClass: 'text-red-500 text-sm mt-1 animate-pulse' 
        };
        const pristine = new Pristine(form, config);

        form.addEventListener('submit', (e) => handleSubmit(e, pristine));
    });
});

// Mobile Menu Toggle
// Mobile Menu Toggle
const menuToggle = document.getElementById('menu-toggle');
const menuClose = document.getElementById('menu-close');
const mobileMenu = document.getElementById('mobile-menu');

if (menuToggle && mobileMenu) {
  menuToggle.addEventListener('click', () => {
      mobileMenu.classList.toggle('active');
  });
}

if (menuClose && mobileMenu) {
    menuClose.addEventListener('click', () => {
        mobileMenu.classList.remove('active');
    });
}

// Header Scroll Effect (Transparent -> White)
const header = document.getElementById('main-header');
if (header && header.hasAttribute('data-transparent')) {
    const onScroll = () => {
        if (window.scrollY > 10) {
            header.classList.remove('bg-transparent', 'text-white', 'border-none');
            header.classList.add('bg-white', 'text-primary', 'shadow-md', 'site-header--scrolled');
        } else {
            header.classList.add('bg-transparent', 'text-white', 'border-none');
            header.classList.remove('bg-white', 'text-primary', 'shadow-md', 'site-header--scrolled');
        }
    };
    
    window.addEventListener('scroll', onScroll, { passive: true });
    // Check initially
    onScroll(); 
}

// Lightbox
import 'fslightbox';

// Swiper
// Swiper
import Swiper from 'swiper';
import { Autoplay, EffectFade, EffectCube, EffectCoverflow, EffectFlip, Navigation, Pagination } from 'swiper/modules';
import 'swiper/css';
import 'swiper/css/effect-fade';
import 'swiper/css/effect-cube';
import 'swiper/css/effect-coverflow';
import 'swiper/css/effect-flip';
import 'swiper/css/navigation';
import 'swiper/css/pagination';

// Hero Slider Interaction
const initSliders = () => {
    const swipers = document.querySelectorAll('.hero-swiper');
    swipers.forEach(el => {
        const effect = el.dataset.effect || 'fade';
        const speed = parseInt(el.dataset.speed) || 1000;
        const autoplayDelay = parseInt(el.dataset.autoplay) || 5000;
        const hasNavigation = el.dataset.navigation === 'true';
        const hasPagination = el.dataset.pagination === 'true';
        
        const modules = [Autoplay, EffectFade, EffectCube, EffectCoverflow, EffectFlip, Navigation, Pagination];
        
        new Swiper(el, {
            modules: modules,
            effect: effect,
            speed: speed,
            autoplay: {
                delay: autoplayDelay,
                disableOnInteraction: false,
            },
            loop: true,
            
            // UI Components
            navigation: hasNavigation ? {
                nextEl: el.querySelector('.swiper-button-next'),
                prevEl: el.querySelector('.swiper-button-prev'),
            } : false,
            
            pagination: hasPagination ? {
                el: el.querySelector('.swiper-pagination'),
                clickable: true,
            } : false,

            // Effect configs
            fadeEffect: { crossFade: true },
            coverflowEffect: {
                rotate: 50,
                stretch: 0,
                depth: 100,
                modifier: 1,
                slideShadows: true,
            },
            cubeEffect: {
                shadow: true,
                slideShadows: true,
                shadowOffset: 20,
                shadowScale: 0.94,
            },
        });
    });
};

// Text Entrance Animation (Simple Intersection Observer)
const initAnimations = () => {
    // Select elements with our specific custom class
    const animatedElements = document.querySelectorAll('.hero-animate-entrance');
    
    if(!animatedElements.length) return;

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                // Animate in
                entry.target.classList.remove('opacity-0', 'translate-y-8');
                entry.target.classList.add('opacity-100', 'translate-y-0');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.1 });
    
    animatedElements.forEach(el => {
        // Prepare initial state
        // We ensure they start hidden and shifted down
        el.classList.add('transition-all', 'duration-700', 'ease-out', 'transform');
        el.classList.add('opacity-0', 'translate-y-8'); // Force state if not present
        observer.observe(el);
    });
};

document.addEventListener('DOMContentLoaded', () => {
    initSliders();
    initAnimations();
});
