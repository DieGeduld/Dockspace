@php
  $headline = get_sub_field('headline');
  $images = get_sub_field('images');
  $layout = get_sub_field('layout') ?: 'masonry';
  $columns = get_sub_field('columns') ?: '4';
  $lightbox = get_sub_field('lightbox');
  
  $columns_class = match($columns) {
    '2' => 'columns-1 sm:columns-2',
    '3' => 'columns-1 sm:columns-2 lg:columns-3',
    '4' => 'columns-2 md:columns-3 lg:columns-4',
    default => 'columns-2 md:columns-3 lg:columns-4'
  };
  
  $grid_class = match($columns) {
    '2' => 'grid-cols-1 sm:grid-cols-2',
    '3' => 'grid-cols-1 sm:grid-cols-2 lg:grid-cols-3',
    '4' => 'grid-cols-2 md:grid-cols-3 lg:grid-cols-4',
    default => 'grid-cols-2 md:grid-cols-3 lg:grid-cols-4'
  };
@endphp

<section class="module-gallery py-16 md:py-24 bg-white">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    
    @if($headline)
      <h2 class="text-2xl md:text-3xl font-semibold mb-10 text-center">
        {{ $headline }}
      </h2>
    @endif
    
    @if($images)
      
      @if($layout === 'masonry')
        {{-- Masonry Layout --}}
        <div class="{{ $columns_class }} gap-4 space-y-4" @if($lightbox) data-lightbox-gallery @endif>
          @foreach($images as $index => $image)
            @php
              // Variiere die Höhen für Masonry-Effekt
              $heights = [180, 200, 220, 240, 260, 280, 300, 320, 350];
              $randomHeight = $heights[array_rand($heights)];
            @endphp
            <div class="break-inside-avoid overflow-hidden rounded-lg">
              <a 
                href="{{ $image['url'] }}" 
                class="block cursor-pointer hover:opacity-90 transition-opacity"
                @if($lightbox) data-lightbox="gallery" data-title="{{ $image['caption'] ?: '' }}" @endif
              >
                <img 
                  src="{{ $image['sizes']['medium_large'] ?? $image['url'] }}" 
                  alt="{{ $image['alt'] }}"
                  class="w-full object-cover"
                  style="height: {{ $randomHeight }}px"
                  loading="lazy"
                >
              </a>
            </div>
          @endforeach
        </div>
        
      @elseif($layout === 'grid')
        {{-- Grid Layout --}}
        <div class="grid {{ $grid_class }} gap-4" @if($lightbox) data-lightbox-gallery @endif>
          @foreach($images as $image)
            <a 
              href="{{ $image['url'] }}" 
              class="aspect-square overflow-hidden rounded-lg cursor-pointer hover:opacity-90 transition-opacity"
              @if($lightbox) data-lightbox="gallery" data-title="{{ $image['caption'] ?: '' }}" @endif
            >
              <img 
                src="{{ $image['sizes']['medium_large'] ?? $image['url'] }}" 
                alt="{{ $image['alt'] }}"
                class="w-full h-full object-cover"
                loading="lazy"
              >
            </a>
          @endforeach
        </div>
        
      @elseif($layout === 'slider')
        {{-- Slider Layout --}}
        <div class="gallery-slider swiper" @if($lightbox) data-lightbox-gallery @endif>
          <div class="swiper-wrapper">
            @foreach($images as $image)
              <div class="swiper-slide">
                <a 
                  href="{{ $image['url'] }}" 
                  class="block aspect-video overflow-hidden rounded-lg"
                  @if($lightbox) data-lightbox="gallery" data-title="{{ $image['caption'] ?: '' }}" @endif
                >
                  <img 
                    src="{{ $image['sizes']['large'] ?? $image['url'] }}" 
                    alt="{{ $image['alt'] }}"
                    class="w-full h-full object-cover"
                    loading="lazy"
                  >
                </a>
              </div>
            @endforeach
          </div>
          <div class="swiper-pagination"></div>
          <div class="swiper-button-prev"></div>
          <div class="swiper-button-next"></div>
        </div>
      @endif
      
    @endif
    
  </div>
</section>
