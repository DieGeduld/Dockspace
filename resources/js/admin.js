/**
 * Admin Script for Google Fonts Auto-Detection
 */
document.addEventListener('DOMContentLoaded', function() {
  // Only run if ACF is present
  if (typeof acf === 'undefined') return;

  // Inject Custom Styles for Dockspace Admin
  const style = document.createElement('style');
  style.innerHTML = `
      .dockspace-hide-ui .acf-input { display: none !important; }
      .dockspace-hide-ui .acf-label { display: none !important; }
      /* Ensure it doesn't take up space */
      .dockspace-hide-ui { margin: 0 !important; padding: 0 !important; height: 0 !important; overflow: hidden !important; border: none !important; }
  `;
  document.head.appendChild(style);

  // Find all Font Name fields
  // In ACF, the wrapper class is applied to the outer .acf-field div
  const fontNameWrappers = document.querySelectorAll('.acf-google-font-name');

  fontNameWrappers.forEach(nameWrapper => {
    // Find corresponding weights wrapper.
    // Since we defined them sequentially in acf-fields.php, 
    // we look for the next sibling that has the weights class.
    let sibling = nameWrapper.nextElementSibling;
    while (sibling) {
        if (sibling.classList.contains('acf-google-font-weights')) {
            initFontField(nameWrapper, sibling);
            break;
        }
        sibling = sibling.nextElementSibling;
    }
  });

  function initFontField(nameWrapper, weightsWrapper) {
      const fontNameInput = nameWrapper.querySelector('input');
      const weightsInput = weightsWrapper.querySelector('input');
      const weightsInputContainer = weightsWrapper.querySelector('.acf-input');
      
      if (!fontNameInput || !weightsInput || !weightsInputContainer) return;
      
      // Hide manual input
      weightsInput.style.display = 'none';
      
      // Create container for checkboxes
      const checkboxContainer = document.createElement('div');
      checkboxContainer.style.marginTop = '10px';
      checkboxContainer.style.padding = '10px';
      checkboxContainer.style.background = '#f9f9f9';
      checkboxContainer.style.border = '1px solid #ddd';
      weightsInputContainer.appendChild(checkboxContainer);

      // Status message element
      const statusMsg = document.createElement('div');
      statusMsg.style.marginTop = '5px';
      statusMsg.style.fontWeight = 'bold';
      fontNameInput.parentElement.appendChild(statusMsg);

      let debounceTimer;

      // Initial check
      if (fontNameInput.value) {
        checkFont(fontNameInput.value);
      }

      // Listener for typing
      fontNameInput.addEventListener('input', function() {
        clearTimeout(debounceTimer);
        statusMsg.innerText = 'Checking...';
        statusMsg.style.color = '#666';
        
        debounceTimer = setTimeout(() => {
          checkFont(this.value);
        }, 600);
      });

      function checkFont(fontName) {
        if (!fontName) {
          statusMsg.innerText = '';
          checkboxContainer.innerHTML = '';
          return;
        }

        // Slugify: "Open Sans" -> "open-sans"
        const slug = fontName.trim().toLowerCase().replace(/\s+/g, '-');
        
        // Use local proxy to avoid CORS issues
        const url = `${DockspaceAdmin.ajaxUrl}?action=dockspace_check_font&slug=${slug}&nonce=${DockspaceAdmin.nonce}`;

        fetch(url)
          .then(response => {
            if (!response.ok) throw new Error('Font not found or API error');
            return response.json();
          })
          .then(data => {
            statusMsg.innerText = `✅ Font "${data.family}" found!`;
            statusMsg.style.color = '#46b450';
            
            renderWeights(data.variants);
          })
          .catch(err => {
            statusMsg.innerText = `❌ Font "${fontName}" not found.`;
            statusMsg.style.color = '#dc3232';
            checkboxContainer.innerHTML = '';
          });
      }

      function renderWeights(variants) {
        checkboxContainer.innerHTML = '<p style="margin-bottom:5px;font-weight:bold;">Select Weights:</p>';
        
        // Get current values
        const currentWeights = weightsInput.value.split(';').map(w => w.trim());

        variants.forEach(variantObj => {
          const id = variantObj.id;
          let label = id;
          
          // Standardize label
          if (id === 'regular') label = '400 (Regular)';
          else if (id === 'italic') label = '400 Italic';
          else if (id === '700') label = '700 (Bold)';
          else if (id === '300') label = '300 (Light)';
          else if (id === '600') label = '600 (Semi-Bold)';
          else if (id === '800') label = '800 (Extra-Bold)';
          
          // Create Checkbox Items
          const labelEl = document.createElement('label');
          labelEl.style.display = 'block';
          labelEl.style.marginRight = '10px';
          labelEl.style.marginBottom = '5px';
          
          const checkbox = document.createElement('input');
          checkbox.type = 'checkbox';
          checkbox.value = (id === 'regular') ? '400' : id;
          checkbox.checked = currentWeights.includes(checkbox.value);
          
          checkbox.addEventListener('change', updateWeightsField);
          
          labelEl.appendChild(checkbox);
          labelEl.appendChild(document.createTextNode(' ' + label));
          checkboxContainer.appendChild(labelEl);
        });
      }

      function updateWeightsField() {
        const checked = Array.from(checkboxContainer.querySelectorAll('input:checked'))
          .map(cb => cb.value);
        
        weightsInput.value = checked.join(';');
        
        // Trigger change for ACF
        const event = new Event('change', { bubbles: true });
        weightsInput.dispatchEvent(event);
      }
  }
});

/**
 * Visual Focus Point Picker
 */
(function($) {
    if (typeof acf === 'undefined') return;

    // Run on initialization and when fields are appended
    acf.addAction('ready_field/type=image', function(field) {
        initFocusPicker(field.$el);
    });

    acf.addAction('append', function($el) {
        // When a new row is added, look for our fields
        const imageFields = $el.find('.dockspace-focus-target');
        imageFields.each(function() {
            initFocusPicker($(this));
        });
    });

    function initFocusPicker($imageWrapper) {
        // Find the corresponding focus input wrapper
        const $row = $imageWrapper.closest('.layout'); // Flexible content row
        if (!$row.length) return; 

        // We look for the input wrapper with our class
        const $inputWrapper = $row.find('.dockspace-focus-input');
        // Note: If we hide the field, the wrapper might be hidden but strictly present in DOM
        if (!$inputWrapper.length) return;

        const $input = $inputWrapper.find('input');
        if (!$input.length) return;

        // Watch for Image Change
        const setupOverlay = () => {
             // Selector fix based on user markup: .image-wrap img OR .view img
             const $img = $imageWrapper.find('.acf-image-uploader img[data-name="image"]');
             
             if (!$img.length) return; // No image selected
             
             // Check if overlay already exists
             if ($imageWrapper.find('.dockspace-focus-overlay').length) return;
             
             // The container we want to attach to is the parent of the image (e.g. .image-wrap)
             const $container = $img.parent();
             
             // Ensure container has relative positioning
             if ($container.css('position') === 'static') {
                 $container.css('position', 'relative');
             }
             
             // It might be inline-block, we want it to wrap tight? 
             // Usually .image-wrap has styling.
             
             // Create overlay container
             const $overlay = $('<div class="dockspace-focus-overlay"></div>').css({
                 position: 'absolute',
                 top: 0,
                 left: 0,
                 width: '100%',
                 height: '100%',
                 cursor: 'crosshair',
                 zIndex: 90
             });
             
             $container.append($overlay);
             
             // Create Reticle
             const $reticle = $('<div class="dockspace-focus-reticle"></div>').css({
                 position: 'absolute',
                 width: '20px',
                 height: '20px',
                 borderRadius: '50%',
                 border: '2px solid white',
                 boxShadow: '0 0 4px rgba(0,0,0,0.8)',
                 backgroundColor: 'rgba(255,255,255,0.3)',
                 transform: 'translate(-50%, -50%)',
                 pointerEvents: 'none',
                 zIndex: 91
             });
             $overlay.append($reticle);
             
             // Initial Position
             const setReticlePos = (xPct, yPct) => {
                 $reticle.css({
                     left: xPct + '%',
                     top: yPct + '%'
                 });
             };
             
             // Parse current value
             let currentVal = $input.val();
             if (!currentVal || currentVal.indexOf('%') === -1) currentVal = '50% 50%';
             
             const parts = currentVal.split(' ');
             const initX = parseFloat(parts[0]) || 50;
             const initY = parseFloat(parts[1]) || 50;
             setReticlePos(initX, initY);
             
             // Interaction Handler
             const updateFocus = (e) => {
                 // Calculate relative position based on valid image dimensions
                 const offset = $overlay.offset();
                 const width = $overlay.width();
                 const height = $overlay.height();
                 
                 let x = e.pageX - offset.left;
                 let y = e.pageY - offset.top;
                 
                 // Clamp
                 if (x < 0) x = 0;
                 if (y < 0) y = 0;
                 if (x > width) x = width;
                 if (y > height) y = height;
                 
                 const xPct = (x / width) * 100;
                 const yPct = (y / height) * 100;
                 
                 setReticlePos(xPct, yPct);
                 
                 // Save rounded values
                 const valStr = Math.round(xPct) + '% ' + Math.round(yPct) + '%';
                 $input.val(valStr).trigger('change');
             };
             
             let isDragging = false;
             
             $overlay.on('mousedown', function(e) {
                 isDragging = true;
                 updateFocus(e);
                 e.preventDefault();
             });
             
             $(document).on('mousemove', function(e) {
                 if (isDragging) {
                     updateFocus(e);
                 }
             });
             
             $(document).on('mouseup', function() {
                 isDragging = false;
             });
        };

        // Try setting up now
        setupOverlay();

        // Also watch for DOM changes (if user changes image)
        const observer = new MutationObserver(function(mutations) {
            setupOverlay();
        });
        
        const targetNode = $imageWrapper.find('.acf-image-uploader')[0];
        if (targetNode) {
            observer.observe(targetNode, { childList: true, subtree: true });
        }
        
        // VISIBILITY SYNC
        // If ACF hides the input field (due to conditional logic), we must hide the overlay.
        const syncVisibility = () => {
             const $overlay = $imageWrapper.find('.dockspace-focus-overlay');
             if ($inputWrapper.is(':visible')) {
                 $overlay.show();
             } else {
                 $overlay.hide();
             }
        };
        
        // Check initially
        // We delay slightly to allow ACF to apply initial conditional logic
        setTimeout(syncVisibility, 200);

        // Observe input wrapper for visibility changes
        const visibilityObserver = new MutationObserver(function(mutations) {
            syncVisibility();
        });
        
        if ($inputWrapper[0]) {
            visibilityObserver.observe($inputWrapper[0], { attributes: true, attributeFilter: ['style', 'class'] });
        }
    }

})(jQuery);
