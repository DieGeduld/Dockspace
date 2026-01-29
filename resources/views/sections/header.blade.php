<header class="sticky top-0 bg-white z-50 border-b border-gray-100 font-sans text-primary">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex justify-between items-center h-16">
          <!-- Logo -->
          <a href="{{ home_url('/') }}" class="flex items-center shrink-0">
            @php
                $logoType = get_field('logo_type', 'option') ?: 'text';
            @endphp

            @if($logoType === 'image' && ($logoId = get_field('logo_image', 'option')))
                @php
                    $logoHeight = get_field('logo_height', 'option') ?: 40;
                @endphp
                <img src="{{ $logoId['url'] }}" alt="{{ $logoId['alt'] ?: get_bloginfo('name') }}" class="h-auto w-auto" style="max-height: {{ $logoHeight }}px;">
            @else
                <span class="text-xl font-bold tracking-tight">
                    {{ get_field('company_name', 'option') ?: get_bloginfo('name') }}
                </span>
            @endif
          </a>
          
          <!-- Desktop Navigation -->
          <!-- Desktop Navigation -->
          @php
            $locations = get_nav_menu_locations();
            $headerMenuId = $locations['header_navigation'] ?? null;
            $headerItems = $headerMenuId ? wp_get_nav_menu_items($headerMenuId) : [];
          @endphp

          @if($headerItems)
          <nav class="hidden md:flex items-center space-x-8">
              @foreach($headerItems as $item)
                <a href="{{ $item->url }}" class="text-sm tracking-wide hover:text-gray-600 transition-colors">{{ $item->title }}</a>
                @if(!$loop->last)
                    <span class="text-gray-300">|</span>
                @endif
              @endforeach
          </nav>
          @endif
          
          <!-- Mobile Menu Button -->
          <button id="menu-toggle" class="md:hidden p-2" aria-label="Menü öffnen">
              <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
              </svg>
          </button>
      </div>
      
      <!-- Mobile Navigation -->
      <!-- Mobile Navigation -->
      @if($headerItems)
      <nav id="mobile-menu" class="mobile-menu hidden md:hidden pb-4">
          <div class="flex flex-col space-y-3">
            @foreach($headerItems as $item)
              <a href="{{ $item->url }}" class="text-sm tracking-wide hover:text-gray-600 transition-colors py-2">{{ $item->title }}</a>
            @endforeach
          </div>
      </nav>
      @endif
  </div>
</header>
