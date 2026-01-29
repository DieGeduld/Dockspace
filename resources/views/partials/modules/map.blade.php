@php
  $headline = get_sub_field('headline');
  $embed_code = get_sub_field('embed_code');
  $info_items = get_sub_field('info_items');
  $map_style = get_sub_field('map_style') ?: 'grayscale';
  
  $map_class = $map_style === 'grayscale' ? 'grayscale hover:grayscale-0 transition-all duration-300' : '';
  
  $icons = [
    'location' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>',
    'car' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"/>',
    'train' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7v8a2 2 0 002 2h6M8 7V5a2 2 0 012-2h4.586a1 1 0 01.707.293l4.414 4.414a1 1 0 01.293.707V15a2 2 0 01-2 2h-2M8 7H6a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2v-2"/>',
    'bike' => '<circle cx="5.5" cy="17.5" r="3.5" stroke-width="2"/><circle cx="18.5" cy="17.5" r="3.5" stroke-width="2"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 6h-3l-4 8h8l-2-5"/>',
    'phone' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>',
    'mail' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>',
  ];
@endphp

<section class="module-map py-16 md:py-24">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    
    @if($headline)
      <h2 class="text-2xl md:text-3xl font-semibold mb-10 text-center">
        {{ $headline }}
      </h2>
    @endif
    
    <div class="grid md:grid-cols-2 gap-8 md:gap-16">
      
      {{-- Map --}}
      <div class="aspect-video md:aspect-[4/3] rounded-lg overflow-hidden">
        @if($embed_code)
          <div class="w-full h-full [&>iframe]:w-full [&>iframe]:h-full [&>iframe]:{{ $map_class }}">
            {!! $embed_code !!}
          </div>
        @else
          <div class="w-full h-full bg-gray-200 flex items-center justify-center">
            <span class="text-gray-400">Google Maps Embed Code fehlt</span>
          </div>
        @endif
      </div>
      
      {{-- Info Items --}}
      @if($info_items)
        <div class="space-y-6">
          @foreach($info_items as $item)
            <div>
              <h3 class="font-semibold text-lg mb-2 flex items-center">
                @if(isset($icons[$item['icon']]))
                  <svg class="w-5 h-5 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    {!! $icons[$item['icon']] !!}
                  </svg>
                @endif
                {{ $item['title'] }}
              </h3>
              @if($item['content'])
                <div class="text-gray-600 prose prose-sm max-w-none">
                  {!! $item['content'] !!}
                </div>
              @endif
            </div>
          @endforeach
        </div>
      @endif
      
    </div>
  </div>
</section>
