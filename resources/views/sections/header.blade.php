@php
    // Theme Options
    $sticky = get_field('header_sticky', 'option');
    // Check page specific setting first, fallback to option
    $transparent = get_field('header_transparent');
    if($transparent === null) $transparent = get_field('header_transparent', 'option');

    // Logic: Transparent header requires Hero module at the top
    if ($transparent) {
        $modules = get_field('modules');
        if (empty($modules) || $modules[0]['acf_fc_layout'] !== 'layout_hero') {
            $transparent = false;
        }
    }
    
    // Header Columns
    $columns = [
        'left' => get_field('header_left', 'option'),
        'center' => get_field('header_center', 'option'),
        'right' => get_field('header_right', 'option'),
    ];

    // Logo Settings
    $logoType = get_field('logo_type', 'option') ?: 'text';
    $logoId = get_field('logo_image', 'option');
    $logoHeight = get_field('logo_height', 'option') ?: 40;
    
    // Navigation Data
    $locations = get_nav_menu_locations();
    $headerMenuId = $locations['header_navigation'] ?? null;
    $headerItems = $headerMenuId ? wp_get_nav_menu_items($headerMenuId) : [];

    // Classes
    $headerClasses = 'z-50 border-b border-gray-100 font-sans transition-all duration-300';
    
    if ($transparent) {
        // Transparent: Absolute positioning to overlay content
        $headerClasses .= ' site-header--transparent absolute top-0 left-0 right-0 bg-transparent border-none text-white';
    } else {
        // Normal: Sticky or Relative
        $headerClasses .= $sticky ? ' sticky top-0' : ' relative';
        $headerClasses .= ' bg-white text-primary';
    }

    // Check for Full Width Layouts in Columns to adjust containers
    $fullWidthCols = [];
    foreach($columns as $key => $rows) {
        $fullWidthCols[$key] = false;
        if($rows) {
            foreach($rows as $m) {
                if(($m['acf_fc_layout'] == 'navigation') && ($m['width_behavior'] ?? '') === 'full') {
                    $fullWidthCols[$key] = true;
                }
            }
        }
    }
@endphp

<header class="{{ $headerClasses }}" id="main-header" {{ $transparent ? 'data-transparent="true"' : '' }}>
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex items-center justify-between h-16">
          
          @foreach(['left', 'center', 'right'] as $colName)
            @php 
                $modules = $columns[$colName]; 
                $alignClass = match($colName) {
                    'left' => $fullWidthCols['left'] ? 'flex-1' : 'justify-start mr-auto',
                    'center' => 'justify-center mx-auto absolute left-0 right-0 pointer-events-none', // Absolute center to avoid shifting
                    'right' => $fullWidthCols['right'] ? 'flex-1' : 'justify-end ml-auto',
                };
            @endphp

            <div class="flex items-center {{ $alignClass }} h-full gap-4 {{ $colName === 'center' ? '' : 'relative z-10' }}">
                @if($colName === 'center')
                    @php
                       $centerInnerClass = 'pointer-events-auto flex items-center gap-4';
                       if($fullWidthCols['center']) {
                           // If center has full width nav, make it span the container width
                           $centerInnerClass .= ' w-full max-w-7xl mx-auto px-4 justify-between';
                       }
                    @endphp
                    <div class="{{ $centerInnerClass }}">
                @endif

                @if($modules)
                    @foreach($modules as $module)
                        @switch($module['acf_fc_layout'])
                            
                            @case('logo')
                                <a href="{{ home_url('/') }}" class="flex items-center shrink-0">
                                    @if($logoType === 'image' && $logoId)
                                        <img src="{{ $logoId['url'] }}" alt="{{ $logoId['alt'] ?: get_bloginfo('name') }}" class="h-auto w-auto object-contain" style="max-height: {{ $logoHeight }}px;">
                                    @else
                                        <span class="text-xl font-bold tracking-tight whitespace-nowrap">
                                            {{ get_field('company_name', 'option') ?: get_bloginfo('name') }}
                                        </span>
                                    @endif
                                </a>
                                @break

                            @case('navigation')
                                @php
                                    $isFullWidth = ($module['width_behavior'] ?? 'auto') === 'full';
                                    $navClass = 'hidden md:flex items-center';
                                    if ($isFullWidth) {
                                        $navClass .= ' flex-1 w-full justify-between';
                                    } else {
                                        $navClass .= ' space-x-6';
                                    }
                                @endphp
                                @if($headerItems)
                                <nav class="{{ $navClass }}">
                                    @foreach($headerItems as $item)
                                        <a href="{{ $item->url }}" class="text-sm font-medium tracking-wide hover:opacity-75 transition-opacity whitespace-nowrap">{{ $item->title }}</a>
                                    @endforeach
                                </nav>
                                @endif
                                @break

                            @case('cta')
                                @php $cta = $module; @endphp
                                @if(!empty($cta['link']))
                                    <a href="{{ $cta['link'] }}" class="hidden md:inline-flex items-center justify-center px-5 py-2 text-sm font-medium rounded-md shadow-sm transition-colors 
                                        {{ ($cta['style'] ?? 'primary') === 'outline' 
                                            ? 'border-2 border-current hover:bg-opacity-10 hover:bg-white' 
                                            : 'border border-transparent text-white bg-primary hover:bg-opacity-90' }}">
                                        {{ $cta['label'] ?: 'Click Here' }}
                                    </a>
                                @endif
                                @break

                            @case('search')
                                <button id="search-toggle" class="p-2 hover:opacity-75 transition-opacity cursor-pointer" aria-label="Search">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                                </button>
                                @break

                        @endswitch
                    @endforeach
                @endif
                
                @if($colName === 'center')
                    </div>
                @endif
            </div>
          @endforeach

          <!-- Mobile Toggle (Always Fixed Right for now) -->
          <div class="md:hidden absolute right-4 z-20">
              <button id="menu-toggle" class="p-2" aria-label="Menü öffnen">
                  <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
              </button>
          </div>

      </div>
      
  <nav id="mobile-menu" class="mobile-menu hidden fixed inset-0 bg-white z-40 pt-20 px-6 overflow-y-auto">
      <div class="flex flex-col space-y-4 text-center">
        @if($headerItems)
            @foreach($headerItems as $item)
            <a href="{{ $item->url }}" class="text-lg font-medium text-gray-900 py-2 border-b border-gray-100">{{ $item->title }}</a>
            @endforeach
        @endif
      </div>
      <button id="menu-close" class="absolute top-5 right-5 p-2" aria-label="Close Menu">
         <svg class="w-6 h-6 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
      </button>
  </nav>

  <!-- Search Modal -->
  <div id="search-modal" class="hidden fixed inset-0 z-[60] bg-black/90 backdrop-blur-sm flex items-center justify-center p-4 transition-all duration-300 opacity-0 pointer-events-none" aria-hidden="true">
      <button id="search-close" class="absolute top-6 right-6 text-white p-2 hover:opacity-75 transition-opacity">
          <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
      </button>
      
      <div class="w-full max-w-4xl relative">
          <form role="search" method="get" class="search-form" action="{{ home_url('/') }}">
              <div class="relative">
                  <input type="search" 
                         class="w-full bg-transparent border-b-2 border-white/30 text-3xl md:text-5xl text-white placeholder-white/40 focus:outline-none focus:border-white py-4 pr-12 font-bold tracking-tight text-center" 
                         placeholder="{{ __('Type and hit enter...', 'dockspace') }}" 
                         value="{{ get_search_query() }}" 
                         name="s"
                         autocomplete="off">
              </div>
          </form>
          
          <div id="search-results" class="mt-8 grid grid-cols-1 gap-4 max-h-[60vh] overflow-y-auto">
              <!-- Results will be injected here -->
          </div>

          <div class="text-center mt-4 text-white/50 text-sm">
              {{ __('Press ESC to close', 'dockspace') }}
          </div>
      </div>
  </div>

</div>
</header>
