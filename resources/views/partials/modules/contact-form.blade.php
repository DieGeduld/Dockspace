@php
  $headline = get_sub_field('headline');
  $intro = get_sub_field('intro');
  $form_shortcode = get_sub_field('form_shortcode');
  $width = get_sub_field('width') ?: 'narrow';
  $subject_options = get_sub_field('subject_options');
  $email_recipient = get_sub_field('email_recipient');
  
  $width_class = match($width) {
    'narrow' => 'max-w-3xl',
    'normal' => 'max-w-5xl',
    'wide' => 'max-w-7xl',
    default => 'max-w-3xl'
  };
  
  $subjects = $subject_options ? array_filter(array_map('trim', explode("\n", $subject_options))) : [];
@endphp

<section class="module-contact-form py-16 md:py-24">
  <div class="{{ $width_class }} mx-auto px-4 sm:px-6 lg:px-8">
    
    @if($headline)
      <h2 class="text-2xl md:text-3xl font-semibold mb-4 text-center">
        {{ $headline }}
      </h2>
    @endif
    
    @if($intro)
      <p class="text-gray-600 text-center mb-10">
        {{ $intro }}
      </p>
    @endif
    
    @if($form_shortcode)
      {{-- Use Contact Form 7 / Gravity Forms / etc --}}
      <div class="contact-form-wrapper">
        {!! do_shortcode($form_shortcode) !!}
      </div>
    @else
      {{-- Fallback: Native Form --}}
      <form 
        action="{{ admin_url('admin-ajax.php') }}" 
        method="POST" 
        class="space-y-6 contact-form-native"
        data-recipient="{{ $email_recipient }}"
      >
        @csrf
        <input type="hidden" name="action" value="contact_form_submit">
        
        {{-- Name & Email Row --}}
        <div class="grid md:grid-cols-2 gap-6">
          <div>
            <label for="contact-name" class="block text-sm font-medium text-gray-700 mb-2">Name *</label>
            <input 
              type="text" 
              id="contact-name" 
              name="name" 
              required
              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-gray-400 focus:border-transparent outline-none transition-all"
              placeholder="Dein Name"
            >
          </div>
          <div>
            <label for="contact-email" class="block text-sm font-medium text-gray-700 mb-2">E-Mail *</label>
            <input 
              type="email" 
              id="contact-email" 
              name="email" 
              required
              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-gray-400 focus:border-transparent outline-none transition-all"
              placeholder="deine@email.at"
            >
          </div>
        </div>
        
        {{-- Phone & Company Row --}}
        <div class="grid md:grid-cols-2 gap-6">
          <div>
            <label for="contact-phone" class="block text-sm font-medium text-gray-700 mb-2">Telefon</label>
            <input 
              type="tel" 
              id="contact-phone" 
              name="phone"
              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-gray-400 focus:border-transparent outline-none transition-all"
              placeholder="+43 ..."
            >
          </div>
          <div>
            <label for="contact-company" class="block text-sm font-medium text-gray-700 mb-2">Unternehmen</label>
            <input 
              type="text" 
              id="contact-company" 
              name="company"
              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-gray-400 focus:border-transparent outline-none transition-all"
              placeholder="Firmenname (optional)"
            >
          </div>
        </div>
        
        {{-- Subject --}}
        @if(!empty($subjects))
          <div>
            <label for="contact-subject" class="block text-sm font-medium text-gray-700 mb-2">Betreff *</label>
            <select 
              id="contact-subject" 
              name="subject" 
              required
              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-gray-400 focus:border-transparent outline-none transition-all bg-white"
            >
              <option value="">Bitte wählen...</option>
              @foreach($subjects as $subject)
                <option value="{{ $subject }}">{{ $subject }}</option>
              @endforeach
            </select>
          </div>
        @endif
        
        {{-- Message --}}
        <div>
          <label for="contact-message" class="block text-sm font-medium text-gray-700 mb-2">Nachricht *</label>
          <textarea 
            id="contact-message" 
            name="message" 
            rows="5" 
            required
            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-gray-400 focus:border-transparent outline-none transition-all resize-none"
            placeholder="Deine Nachricht an uns..."
          ></textarea>
        </div>
        
        {{-- Privacy Checkbox --}}
        <div class="flex items-start">
          <input 
            type="checkbox" 
            id="contact-privacy" 
            name="privacy" 
            required
            class="mt-1 w-4 h-4 border-gray-300 rounded focus:ring-gray-400"
          >
          <label for="contact-privacy" class="ml-3 text-sm text-gray-600">
            Ich stimme der Verarbeitung meiner Daten gemäß der 
            <a href="{{ get_privacy_policy_url() }}" class="underline hover:text-gray-900" target="_blank">Datenschutzerklärung</a> zu. *
          </label>
        </div>
        
        {{-- Honeypot --}}
        <div class="hidden" aria-hidden="true">
          <input type="text" name="website" tabindex="-1" autocomplete="off">
        </div>
        
        {{-- Submit Button --}}
        <div>
          <button 
            type="submit"
            class="w-full md:w-auto px-8 py-3 bg-boxx-gray text-white font-semibold rounded-lg hover:bg-gray-700 transition-colors focus:ring-2 focus:ring-offset-2 focus:ring-gray-400"
          >
            Nachricht senden
          </button>
        </div>
        
        {{-- Form Messages --}}
        <div class="form-messages hidden"></div>
      </form>
    @endif
    
  </div>
</section>
