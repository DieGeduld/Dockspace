/**
 * Admin Script for Google Fonts Auto-Detection
 */
document.addEventListener('DOMContentLoaded', function() {
  // Only run if ACF is present
  if (typeof acf === 'undefined') return;

  const fontNameField = document.querySelector('.acf-google-font-name input');
  const weightsField = document.querySelector('.acf-google-font-weights input');
  const weightsWrapper = document.querySelector('.acf-google-font-weights .acf-input');

  if (!fontNameField || !weightsField || !weightsWrapper) return;

  // Hide manual input
  weightsField.style.display = 'none';

  // Create container for checkboxes
  const checkboxContainer = document.createElement('div');
  checkboxContainer.style.marginTop = '10px';
  checkboxContainer.style.padding = '10px';
  checkboxContainer.style.background = '#f9f9f9';
  checkboxContainer.style.border = '1px solid #ddd';
  weightsWrapper.appendChild(checkboxContainer);

  // Status message element
  const statusMsg = document.createElement('div');
  statusMsg.style.marginTop = '5px';
  statusMsg.style.fontWeight = 'bold';
  fontNameField.parentElement.appendChild(statusMsg);

  let debounceTimer;

  // Initial check
  if (fontNameField.value) {
    checkFont(fontNameField.value);
  }

  // Listener
  fontNameField.addEventListener('input', function() {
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
    const currentWeights = weightsField.value.split(';').map(w => w.trim());

    // Filter for clean weights usually used (optional: filter italics if you want simplified)
    // Map API variants to standard weights
    // API: "regular", "300", "700", "300italic"
    // We Map "regular" -> "400"
    
    const weightMap = {
      'regular': '400',
      'italic': '400italic'
    };

    variants.forEach(variant => {
      // Normalize variant name for value
      let value = variant.id || variant; // API structure varies sometimes? Actually helper returns strings or objects?
      // Helper API returns array of strings e.g. ["100", "100italic", "regular", ...] check response
      
      // Usually API returns objects in 'variants', but /fonts/{slug} returns object with 'variants' check structure
    });
    
    // Actually the helper API returns variants as an array of objects usually: {id: 'regular', fontFamily: ...} 
    // Wait, simpler API returns array of objects with id. 
    
    // Let's implement check.
    // data.variants is array of objects: {id: '100', local: Array, url: ...}
    
    variants.forEach(variantObj => {
      const id = variantObj.id;
      let label = id;
      
      // Standardize label
      if (id === 'regular') label = '400 (Regular)';
      if (id === 'italic') label = '400 Italic';
      if (id === '700') label = '700 (Bold)';
      
      // Create Checkbox
      const labelEl = document.createElement('label');
      labelEl.style.display = 'block';
      labelEl.style.marginRight = '10px';
      labelEl.style.marginBottom = '5px';
      
      const checkbox = document.createElement('input');
      checkbox.type = 'checkbox';
      checkbox.value = (id === 'regular') ? '400' : id; // Store "400" instead of "regular" for CSS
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
    
    weightsField.value = checked.join(';');
    
    // Trigger change for ACF
    const event = new Event('change', { bubbles: true });
    weightsField.dispatchEvent(event);
  }
});
