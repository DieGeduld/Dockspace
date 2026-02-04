@php
  $media_type = get_sub_field('media_type') ?: 'image';
  $background_image = get_sub_field('background_image');
  $background_video = get_sub_field('background_video');
  $overlay_text = get_sub_field('overlay_text');
  $text_color = get_sub_field('text_color') ?: '#ffffff';
  // Retrieve Options Group
  $options = get_sub_field('hero_options');
  
  // Parse subfields from group (or fallback if not saved yet)
  $display_mode = $options['image_display_mode'] ?? get_sub_field('image_display_mode') ?? 'background';
  $focus_point = $options['focus_point'] ?? get_sub_field('focus_point') ?? '50% 50%';
  $height = $options['height'] ?? get_sub_field('height') ?? 'medium';
  $overlay_opacity = $options['overlay_opacity'] ?? get_sub_field('overlay_opacity') ?? 30;
  
  $enable_parallax = $options['enable_parallax'] ?? false;
  $enable_scroll_indicator = $options['enable_scroll_indicator'] ?? false;
  $enable_entrance_animation = $options['enable_entrance_animation'] ?? true;
  
  $gallery = get_sub_field('background_gallery');
  $buttons = get_sub_field('buttons');
  
  $parallax_class = $enable_parallax ? 'parallax-content' : ''; // We might use JS, or bg-fixed
  $animation_class = $enable_entrance_animation ? 'hero-animate-entrance' : '';
  
  $is_inline = ($media_type === 'image' && $display_mode === 'inline');
  
  $height_class = match($height) {
    'small' => 'h-[40vh]',
    'medium' => 'h-[50vh] md:h-[70vh]',
    'large' => 'h-screen',
    default => 'h-[50vh] md:h-[70vh]'
  };
  
  if ($is_inline) {
     $height_class = 'h-auto'; 
  }
  
  $overlay_decimal = $overlay_opacity / 100;
  $slider_speed = $options['slider_speed'] ?? 1000;
  $slider_autoplay = $options['slider_autoplay'] ?? 5000;
  $slider_navigation = $options['slider_navigation'] ?? true;
  $slider_pagination = $options['slider_pagination'] ?? true;
@endphp

<section class="module-hero relative w-full {{ $height_class }} overflow-hidden">
  
  {{-- Background Media --}}
  @if($media_type === 'video' && $background_video)
    <video 
      class="absolute inset-0 w-full h-full object-cover"
      autoplay 
      muted 
      loop 
      playsinline
    >
      <source src="{{ $background_video['url'] }}" type="{{ $background_video['mime_type'] }}">
    </video>

  @elseif($media_type === 'slider' && $gallery)
     <div 
        class="swiper hero-swiper absolute inset-0 w-full h-full" 
        data-effect="{{ $slider_transition }}"
        data-speed="{{ $slider_speed }}"
        data-autoplay="{{ $slider_autoplay }}"
        data-navigation="{{ $slider_navigation ? 'true' : 'false' }}"
        data-pagination="{{ $slider_pagination ? 'true' : 'false' }}"
     >
        <div class="swiper-wrapper">
            @foreach($gallery as $image)
                <div class="swiper-slide h-full w-full">
                    <div 
                        class="absolute inset-0 bg-cover bg-center"
                        style="background-image: url('{{ $image['url'] }}');"
                    ></div>
                </div>
            @endforeach
        </div>
        
        @if($slider_navigation)
            <div class="swiper-button-next text-white"></div>
            <div class="swiper-button-prev text-white"></div>
        @endif
        
        @if($slider_pagination)
            <div class="swiper-pagination"></div>
        @endif
     </div>

    
  @elseif($background_image)
    
     @if($is_inline)
        <img 
          src="{{ $background_image['url'] }}" 
          class="w-full h-auto block relative z-0"
          style="object-position: {{ $focus_point }};" 
          alt="{{ $background_image['alt'] ?: 'Hero Image' }}"
        >
     @else
        <div 
          class="absolute inset-0 bg-cover bg-no-repeat {{ $enable_parallax ? 'bg-fixed' : '' }}"
          style="background-image: url('{{ $background_image['url'] }}'); background-position: {{ $focus_point }};"
        >
        </div>
     @endif

  @else
    {{-- Fallback Gradient --}}
    @if(!$is_inline)
        <div class="absolute inset-0 bg-gradient-to-br from-gray-400 to-gray-600"></div>
    @endif
  @endif
  
  {{-- Overlay --}}
  <div 
    class="absolute inset-0 z-10 pointer-events-none"
    style="background-color: rgba(0, 0, 0, {{ $overlay_decimal }})"
  ></div>
  
  {{-- Content --}}
  <div class="hero-overlay absolute inset-0 z-20 flex items-center justify-center pointer-events-none">
    @if($overlay_text)
      <div class="hero-text text-center px-4 max-w-4xl mx-auto" style="color: {{ $text_color }}">
        <div class="{{ $animation_class }}" style="animation-delay: 0.2s;">
            @foreach(explode("\n", $overlay_text) as $line)
            @if(trim($line))
                <span class="block pointer-events-auto leading-tight mb-2">{{ trim($line) }}</span>
            @endif
            @endforeach
        </div>

        @if($buttons)
            <div class="mt-8 flex flex-wrap justify-center gap-4 {{ $animation_class }}" style="animation-delay: 0.4s;">
                @foreach($buttons as $btn)
                    @php
                        $link = $btn['link'];
                        $style = $btn['style'];
                        if(!$link) continue;
                        
                        $btn_classes = ($style === 'outline') 
                            ? 'border-2 border-current hover:bg-white hover:text-black transition-colors px-6 py-3 rounded uppercase tracking-wider text-sm font-semibold'
                            : 'bg-white text-black hover:bg-gray-200 transition-colors px-6 py-3 rounded uppercase tracking-wider text-sm font-semibold border-2 border-white';
                    @endphp
                    <a href="{{ $link['url'] }}" target="{{ $link['target'] ?? '_self' }}" class="inline-block pointer-events-auto {{ $btn_classes }}">
                        {{ $link['title'] }}
                    </a>
                @endforeach
            </div>
        @endif
      </div>
    @endif
  </div>

  @if($enable_scroll_indicator)
    <button class="hero-scroll-down absolute bottom-8 left-1/2 -translate-x-1/2 z-20 animate-bounce pointer-events-auto cursor-pointer focus:outline-none" style="color: {{ $text_color }}" aria-label="{{ __('Scroll Down', 'dockspace') }}">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-8 h-8">
            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
        </svg>
    </button>
  @endif
  
</section>
