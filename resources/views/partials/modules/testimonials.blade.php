@php
  $headline = get_sub_field('headline');
  $items = get_sub_field('items') ?: [];
  $layout = get_sub_field('layout') ?: 'grid';
  $show_rating = get_sub_field('show_rating');
  
  $count = count($items);
  
  // Auto-switch to slider if more than 3 items
  if ($count > 3) {
      $layout = 'slider';
  }
  
  // Grid Fallback Classes (Mobile 1, Tablet 2, Desktop 3)
  $grid_class = 'grid-cols-1'; // Mobile default
  if ($count >= 2) $grid_class .= ' sm:grid-cols-2';
  if ($count >= 3) $grid_class .= ' lg:grid-cols-3';
@endphp

<section class="module-testimonials py-16 md:py-24 bg-white">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    
    @if($headline)
      <h2 class="text-2xl md:text-3xl font-semibold mb-12 text-center">
        {{ $headline }}
      </h2>
    @endif
    
    @if($items)
      
      @if($layout === 'slider')
        {{-- Slider Layout --}}
        <div class="testimonials-slider swiper">
          <div class="swiper-wrapper">
            @foreach($items as $item)
              <div class="swiper-slide">
                @include('partials.modules.components.testimonial-card', ['item' => $item, 'show_rating' => $show_rating])
              </div>
            @endforeach
          </div>
          <div class="swiper-pagination mt-8"></div>
        </div>
        
      @else
        {{-- Grid Layout --}}
        <div class="grid gap-8 {{ $grid_class }}">
          @foreach($items as $item)
            @include('partials.modules.components.testimonial-card', ['item' => $item, 'show_rating' => $show_rating])
          @endforeach
        </div>
      @endif
      
    @endif
    
  </div>
</section>
