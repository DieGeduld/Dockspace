import.meta.glob([
  '../images/**',
  '../fonts/**',
]);

// Custom Form Handling
const handleSubmit = (event) => {
  event.preventDefault();
  const form = event.target;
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
        form.addEventListener('submit', handleSubmit);
    });
});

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
