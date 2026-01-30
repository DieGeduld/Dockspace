@php
  $headline = get_sub_field('headline');
  $content = get_sub_field('content');
  $button = get_sub_field('button');
  $image = get_sub_field('image');
  $layout = get_sub_field('layout') ?: 'text_left';
  $background = get_sub_field('background') ?: 'white';
  $image_ratio = get_sub_field('image_ratio') ?: '4/3';
  
  $bg_classes = match($background) {
    'white' => 'bg-white',
    'light' => 'bg-secondary',
    'dark' => 'bg-primary text-white',
    default => 'bg-white'
  };
  
  $text_classes = match($background) {
    'dark' => 'text-white/80',
    default => 'text-gray-600'
  };
  
  $ratio_class = match($image_ratio) {
    '4/3' => 'aspect-[4/3]',
    '16/9' => 'aspect-video',
    '1/1' => 'aspect-square',
    'auto' => '',
    default => 'aspect-[4/3]'
  };
@endphp

<section class="module-text-image py-16 md:py-24 {{ $bg_classes }}">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="grid md:grid-cols-2 gap-8 md:gap-16 items-start">
      
      {{-- Text Content --}}
      <div class="{{ $layout === 'text_right' ? 'order-2 md:order-2' : 'order-2 md:order-1' }}">
        @if($headline)
          <h2 class="text-2xl md:text-3xl font-semibold mb-6 leading-tight">
            {{ $headline }}
          </h2>
        @endif
        
        @if($content)
          <div class="{{ $text_classes }} leading-relaxed prose prose-lg max-w-none [&>p]:mb-4 [&>p:last-child]:mb-0">
            {!! $content !!}
          </div>
        @endif
        
        @if($button)
          <a 
            href="{{ $button['url'] }}" 
            class="inline-block mt-6 px-6 py-3 bg-primary text-white font-semibold rounded-lg hover:bg-gray-700 transition-colors"
            @if($button['target']) target="{{ $button['target'] }}" @endif
          >
            {{ $button['title'] }}
          </a>
        @endif
      </div>
      
      {{-- Image --}}
      <div class="{{ $layout === 'text_right' ? 'order-1 md:order-1' : 'order-1 md:order-2' }}">
        @if($image)
             @php
                $enableLightbox = get_sub_field('enable_lightbox');
                // Unique ID for lightbox gallery if multiple on page? text-image usually single image.
                $lightboxId = 'lightbox-' . uniqid();
             @endphp

            <div class="{{ $ratio_class }} overflow-hidden item-image">
                @if($enableLightbox)
                    <a href="{{ $image['url'] }}" data-fslightbox="{{ $lightboxId }}" class="block w-full h-full cursor-zoom-in">
                        <img 
                          src="{{ $image['url'] }}" 
                          alt="{{ $image['alt'] ?: $headline }}"
                          class="w-full h-full object-cover transition-transform duration-500 hover:scale-105"
                          loading="lazy"
                        >
                    </a>
                @else
                    <img 
                      src="{{ $image['url'] }}" 
                      alt="{{ $image['alt'] ?: $headline }}"
                      class="w-full h-full object-cover"
                      loading="lazy"
                    >
                @endif
            </div>
        @else
          <div class="{{ $ratio_class }} bg-gray-200 flex items-center justify-center rounded-lg">
            <span class="text-gray-400 text-sm">Bild Placeholder</span>
          </div>
        @endif
      </div>
      
    </div>
  </div>
</section>
