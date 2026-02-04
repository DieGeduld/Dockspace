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

    // Testimonials Slider
    const testimonialSwipers = document.querySelectorAll('.testimonials-slider');
    testimonialSwipers.forEach(el => {
        new Swiper(el, {
            modules: [Pagination, Autoplay],
            slidesPerView: 1,
            spaceBetween: 30, // gap-8 equivalent
            loop: true,
            autoplay: {
                delay: 6000,
                disableOnInteraction: false,
            },
            pagination: {
                el: el.querySelector('.swiper-pagination'),
                clickable: true,
            },
            breakpoints: {
                // Mobile (default) -> 1 is set above
                // Tablet
                768: {
                    slidesPerView: 2,
                },
                // Desktop
                1024: {
                    slidesPerView: 3,
                },
            }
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

// Search Modal
const searchToggle = document.getElementById('search-toggle');
const searchModal = document.getElementById('search-modal');
const searchClose = document.getElementById('search-close');
const searchInput = searchModal ? searchModal.querySelector('input') : null;

if (searchToggle && searchModal) {
    const openSearch = () => {
        searchModal.classList.remove('hidden');
        // Small delay to allow display:block to apply before opacity transition
        requestAnimationFrame(() => {
            searchModal.classList.remove('opacity-0', 'pointer-events-none');
            searchModal.setAttribute('aria-hidden', 'false');
            if(searchInput) searchInput.focus();
        });
        document.body.style.overflow = 'hidden'; // Prevent scrolling
    };

    const closeSearch = () => {
        searchModal.classList.add('opacity-0', 'pointer-events-none');
        searchModal.setAttribute('aria-hidden', 'true');
        setTimeout(() => {
            searchModal.classList.add('hidden');
            document.body.style.overflow = '';
        }, 300); // Match transition duration
    };

    searchToggle.addEventListener('click', (e) => {
        e.preventDefault();
        openSearch();
    });

    if (searchClose) {
        searchClose.addEventListener('click', closeSearch);
    }

    // Close on ESC
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && !searchModal.classList.contains('hidden')) {
            closeSearch();
        }
    });

    // Close on click outside (optional, strict modal maybe better?)
    // But modal covers screen with bg-black/90
    searchModal.addEventListener('click', (e) => {
        if (e.target === searchModal) {
            closeSearch();
        }
    });
    
    // Live Search Logic
    let searchTimeout;
    const resultsContainer = document.getElementById('search-results');
    
    // UI Helpers
    const showLoading = () => {
        resultsContainer.innerHTML = `
            <div class="flex justify-center items-center py-8">
                <svg class="animate-spin h-8 w-8 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
            </div>`;
    };

    // Keyboard Navigation State
    let selectedIndex = -1;
    let resultLinks = [];

    const updateSelection = () => {
        resultLinks.forEach((el, idx) => {
            if (idx === selectedIndex) {
                el.classList.add('bg-white/20');
                el.scrollIntoView({ block: 'nearest' });
            } else {
                el.classList.remove('bg-white/20');
            }
        });
    };
    
    if (searchInput && resultsContainer) {
        
        // Input Handler (Debounced Search)
        searchInput.addEventListener('input', (e) => {
            const term = e.target.value.trim();
            
            clearTimeout(searchTimeout);
            selectedIndex = -1; // Reset selection
            
            if (term.length < 3) {
                resultsContainer.innerHTML = '';
                return;
            }
            
            searchTimeout = setTimeout(() => {
                showLoading();
                
                const formData = new FormData();
                formData.append('action', 'dockspace_live_search');
                formData.append('s', term);
                
                fetch(DockspaceAdmin.ajaxUrl + '?action=dockspace_live_search&s=' + encodeURIComponent(term))
                .then(response => response.json())
                .then(res => {
                     if (res.success && res.data.length > 0) {
                         resultsContainer.innerHTML = res.data.map(item => `
                             <a href="${item.url}" class="search-result-item block p-6 bg-white/10 hover:bg-white/20 rounded-lg transition-colors group focus:outline-none focus:bg-white/20">
                                <h3 class="text-xl font-bold text-white group-hover:text-primary-light mb-2">${item.title}</h3>
                                <div class="text-white/70 text-sm line-clamp-2">${item.excerpt}</div>
                                ${item.date ? `<div class="mt-2 text-xs text-white/40 uppercase tracking-widest">${item.date}</div>` : ''}
                             </a>
                         `).join('');
                         
                         // refresh list
                         resultLinks = resultsContainer.querySelectorAll('.search-result-item');
                         
                         // Auto-select first result
                         if (resultLinks.length > 0) {
                             selectedIndex = 0;
                             updateSelection();
                         }
                     } else {
                         resultsContainer.innerHTML = '<div class="text-white text-center py-4">No results found.</div>';
                         resultLinks = [];
                     }
                })
                .catch(err => {
                    console.error(err);
                    resultsContainer.innerHTML = '<div class="text-red-400 text-center py-4">Error fetching results.</div>';
                });
            }, 500); // Debounce 500ms
        });

        // Keyboard Handler
        searchInput.addEventListener('keydown', (e) => {
            if (!resultLinks.length) return;

            if (e.key === 'ArrowDown') {
                e.preventDefault();
                selectedIndex = (selectedIndex + 1) % resultLinks.length;
                updateSelection();
            } else if (e.key === 'ArrowUp') {
                e.preventDefault();
                selectedIndex = (selectedIndex - 1 + resultLinks.length) % resultLinks.length;
                updateSelection();
            } else if (e.key === 'Enter') {
                e.preventDefault();
                e.stopPropagation(); // Stop form submission
                
                // If nothing selected, pick the first one
                const targetIndex = selectedIndex > -1 ? selectedIndex : 0;
                
                if (resultLinks[targetIndex]) {
                    window.location.href = resultLinks[targetIndex].href;
                }
            }
        });
    }
}

// Hero Scroll Indicator
const initScrollDown = () => {
    const buttons = document.querySelectorAll('.hero-scroll-down');
    buttons.forEach(btn => {
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            const hero = btn.closest('.module-hero');
            if(hero && hero.nextElementSibling) {
                hero.nextElementSibling.scrollIntoView({ behavior: 'smooth' });
            }
        });
    });
};

document.addEventListener('DOMContentLoaded', () => {
    initSliders();
    initAnimations();
    initScrollDown();
});
