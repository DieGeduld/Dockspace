/**
 * Admin Script for Google Fonts Auto-Detection
 */
document.addEventListener('DOMContentLoaded', function() {
  // Only run if ACF is present
  if (typeof acf === 'undefined') return;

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
