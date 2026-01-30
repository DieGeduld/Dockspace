import.meta.glob([
  '../images/**',
  '../fonts/**',
]);

// Mobile Menu Toggle
const menuToggle = document.getElementById('menu-toggle');
const mobileMenu = document.getElementById('mobile-menu');

if (menuToggle && mobileMenu) {
  menuToggle.addEventListener('click', () => {
      mobileMenu.classList.toggle('active');
  });
}

// Header Scroll Effect (Transparent -> White)
const header = document.getElementById('main-header');
if (header && header.hasAttribute('data-transparent')) {
    const onScroll = () => {
        if (window.scrollY > 10) {
            header.classList.remove('bg-transparent', 'text-white', 'border-none');
            header.classList.add('bg-white', 'text-primary', 'shadow-md');
        } else {
            header.classList.add('bg-transparent', 'text-white', 'border-none');
            header.classList.remove('bg-white', 'text-primary', 'shadow-md');
        }
    };
    
    window.addEventListener('scroll', onScroll, { passive: true });
    // Check initially
    onScroll(); 
}

// Lightbox
import 'fslightbox';
