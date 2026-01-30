@php
    // Settings
    $layout = get_field('footer_layout', 'option') ?: '4';
    $brandText = get_field('footer_brand_text', 'option');
    $copyright = get_field('footer_copyright', 'option') ?: '© {year}';
    $copyright = str_replace('{year}', date('Y'), $copyright);
    $socials = get_field('footer_social', 'option');
    
    // Newsletter
    $newsEnabled = get_field('footer_newsletter_enable', 'option');
    $newsTitle = get_field('footer_newsletter_title', 'option');
    $newsText = get_field('footer_newsletter_text', 'option');
    $newsShortcode = get_field('footer_newsletter_shortcode', 'option');

    // Menus
    $locations = get_nav_menu_locations();
    
    $footerMenuId = $locations['footer_navigation'] ?? null;
    $footerItems = $footerMenuId ? wp_get_nav_menu_items($footerMenuId) : [];

    $legalMenuId = $locations['footer_legal'] ?? null;
    $legalItems = $legalMenuId ? wp_get_nav_menu_items($legalMenuId) : [];

    // Grid Classes
    $gridClass = match($layout) {
        '2' => 'md:grid-cols-2',
        '3' => 'md:grid-cols-3',
        default => 'md:grid-cols-4',
    };
@endphp

<footer class="bg-secondary pt-16 pb-8 mt-auto border-t border-gray-200">
  <div class="container">
      
      <!-- Top Grid -->
      <div class="grid grid-cols-1 {{ $gridClass }} gap-12 mb-12">
          
          <!-- Column 1: Brand -->
          <div class="flex flex-col items-start">
            <a href="{{ home_url('/') }}" class="inline-block mb-4 text-2xl font-bold tracking-tight text-primary">
                {{ get_bloginfo('name') }}
            </a>
            
            @if($brandText)
                <p class="text-gray-600 mb-6 text-sm leading-relaxed">{{ $brandText }}</p>
            @endif

            @if($socials)
            <div class="flex space-x-4 mt-auto">
                @foreach($socials as $social)
                    <a href="{{ $social['url'] }}" class="text-gray-400 hover:text-primary transition-colors" aria-label="{{ ucfirst($social['network']) }}" target="_blank" rel="noopener noreferrer">
                         {{-- Simple Icon Logic --}}
                        @if($social['network'] == 'instagram')
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069z"/></svg>
                        @elseif($social['network'] == 'facebook')
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                        @elseif($social['network'] == 'linkedin')
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
                        @elseif($social['network'] == 'twitter')
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/></svg>
                        @elseif($social['network'] == 'youtube')
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                        @endif
                    </a>
                @endforeach
            </div>
            @endif
          </div>

          <!-- Column 2: Navigation -->
          <div class="{{ $layout === '2' ? '' : 'col-span-1 md:col-span-2 lg:col-span-1' }}">
              @if($footerItems)
                  <h4 class="font-bold text-gray-900 mb-4">{{ __('Menu', 'dockspace') }}</h4>
                  <ul class="space-y-2">
                    @foreach($footerItems as $item)
                        <li><a href="{{ $item->url }}" class="text-gray-600 hover:text-primary transition-colors text-sm">{{ $item->title }}</a></li>
                    @endforeach
                  </ul>
              @endif
          </div>
        
          @if($layout === '4')
             <!-- Extra Spacer or Second Menu could go here in 4-col -->
             <!-- For now, we just let the space exist or duplicate menu logic if needed. 
                  Given the request, we'll just leave it as space or extend main menu.
                  Actually, if 4 columns: Brand, Menu, Newsletter takes 2? Or Brand, Menu, Empty, Newsletter?
                  Let's make Newsletter span 2 cols if layout is 3? No.
                  Let's just put Newsletter in the last slot.
              -->
             <div class="hidden md:block"></div> 
          @endif

          <!-- Last Column: Newsletter -->
          @if($newsEnabled)
          <div class="{{ $layout === '2' ? 'col-span-1' : '' }}">
               @if($newsTitle)
                <h4 class="font-bold text-gray-900 mb-4">{{ $newsTitle }}</h4>
               @endif
               
               @if($newsText)
                   <p class="text-gray-600 mb-4 text-sm">{{ $newsText }}</p>
               @endif
               
               @if($newsShortcode)
                <div class="newsletter-form">
                    {!! do_shortcode($newsShortcode) !!}
                </div>
               @else
                <form class="flex flex-col space-y-2" onsubmit="event.preventDefault();">
                    <input type="email" placeholder="Your email address" class="px-4 py-2 border border-gray-300 rounded focus:ring-2 focus:ring-primary focus:border-primary">
                    <button class="btn bg-primary text-white text-sm py-2 px-4 shadow-none">Subscribe</button>
                    <p class="text-xs text-gray-400 mt-2">Demo form only.</p>
                </form>
               @endif
          </div>
          @endif

      </div>

      <!-- Bottom Bar -->
      <div class="flex flex-col md:flex-row md:items-center justify-between pt-8 border-t border-gray-200">
          <div class="text-sm text-gray-500 mb-4 md:mb-0">
              {!! $copyright !!}
          </div>
          
          @if($legalItems)
          <div class="flex space-x-6">
              @foreach($legalItems as $item)
                <a href="{{ $item->url }}" class="text-sm text-gray-500 hover:text-primary transition-colors">{{ $item->title }}</a>
              @endforeach
          </div>
          @endif
      </div>
  </div>
</footer>
