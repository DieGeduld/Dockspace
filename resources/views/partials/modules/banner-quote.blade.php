@php
  $quote = get_sub_field('quote');
  $subline = get_sub_field('subline');
  $background_image = get_sub_field('background_image');
  $height = get_sub_field('height') ?: 'medium';
  $overlay_opacity = get_sub_field('overlay_opacity') ?: 40;
  
  $height_class = match($height) {
    'small' => 'h-[40vh]',
    'medium' => 'h-[40vh] md:h-[50vh]',
    'large' => 'h-[50vh] md:h-[70vh]',
    default => 'h-[40vh] md:h-[50vh]'
  };
  
  $overlay_decimal = $overlay_opacity / 100;
@endphp

<section class="module-banner-quote relative w-full {{ $height_class }} overflow-hidden">
  
  {{-- Background --}}
  @if($background_image)
    <div 
      class="absolute inset-0 bg-cover bg-center bg-no-repeat"
      style="background-image: url('{{ $background_image['url'] }}')"
    ></div>
  @else
    <div class="absolute inset-0 bg-gradient-to-r from-gray-700 to-gray-900"></div>
  @endif
  
  {{-- Overlay --}}
  <div 
    class="absolute inset-0"
    style="background-color: rgba(0, 0, 0, {{ $overlay_decimal }})"
  ></div>
  
  {{-- Content --}}
  <div class="relative h-full flex items-center justify-center text-center px-4">
    <div class="max-w-3xl">
      @if($quote)
        <blockquote class="text-2xl md:text-4xl font-semibold text-white leading-relaxed">
          „{{ $quote }}"
        </blockquote>
      @endif
      
      @if($subline)
        <p class="mt-4 text-white/70 text-lg">{{ $subline }}</p>
      @endif
    </div>
  </div>
  
</section>
