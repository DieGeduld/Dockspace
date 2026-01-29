@php
  $media_type = get_sub_field('media_type') ?: 'image';
  $background_image = get_sub_field('background_image');
  $background_video = get_sub_field('background_video');
  $overlay_text = get_sub_field('overlay_text');
  $height = get_sub_field('height') ?: 'medium';
  $overlay_opacity = get_sub_field('overlay_opacity') ?: 30;
  $text_color = get_sub_field('text_color') ?: '#ffffff';
  
  $height_class = match($height) {
    'small' => 'h-[50vh]',
    'medium' => 'h-[50vh] md:h-[70vh]',
    'large' => 'h-screen',
    default => 'h-[50vh] md:h-[70vh]'
  };
  
  $overlay_decimal = $overlay_opacity / 100;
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
  @elseif($background_image)
    <div 
      class="absolute inset-0 bg-cover bg-center bg-no-repeat"
      style="background-image: url('{{ $background_image['url'] }}')"
    >
    </div>
  @else
    <div class="absolute inset-0 bg-gradient-to-br from-gray-400 to-gray-600"></div>
  @endif
  
  {{-- Overlay --}}
  <div 
    class="absolute inset-0"
    style="background-color: rgba(0, 0, 0, {{ $overlay_decimal }})"
  ></div>
  
  {{-- Content --}}
  <div class="hero-overlay absolute inset-0 flex items-center justify-center">
    @if($overlay_text)
      <div class="hero-text text-center px-4" style="color: {{ $text_color }}">
        @foreach(explode("\n", $overlay_text) as $line)
          @if(trim($line))
            <span class="block">{{ trim($line) }}</span>
          @endif
        @endforeach
      </div>
    @endif
  </div>
  
</section>
