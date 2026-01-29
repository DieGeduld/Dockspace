@php
  $avatar = $item['avatar'] ?? null;
  $name = $item['name'] ?? '';
  $position = $item['position'] ?? '';
  $quote = $item['quote'] ?? '';
  $rating = $item['rating'] ?? 5;
@endphp

<div class="testimonial-card bg-boxx-light rounded-lg p-6 md:p-8">
  <div class="flex items-center mb-4">
    {{-- Avatar --}}
    @if($avatar)
      <img 
        src="{{ $avatar['sizes']['thumbnail'] ?? $avatar['url'] }}" 
        alt="{{ $name }}"
        class="w-14 h-14 rounded-full object-cover"
      >
    @else
      <div class="w-14 h-14 bg-gray-300 rounded-full flex items-center justify-center text-gray-500 text-xs">
        {{ substr($name, 0, 2) }}
      </div>
    @endif
    
    <div class="ml-4">
      @if($name)
        <div class="font-semibold">{{ $name }}</div>
      @endif
      @if($position)
        <div class="text-sm text-gray-500">{{ $position }}</div>
      @endif
    </div>
  </div>
  
  @if($quote)
    <blockquote class="text-gray-600 leading-relaxed">
      „{{ $quote }}"
    </blockquote>
  @endif
  
  {{-- Star Rating --}}
  @if($show_rating && $rating > 0)
    <div class="flex mt-4 text-yellow-500">
      @for($i = 1; $i <= 5; $i++)
        <svg class="w-5 h-5 {{ $i <= $rating ? 'text-yellow-500' : 'text-gray-300' }}" fill="currentColor" viewBox="0 0 20 20">
          <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
        </svg>
      @endfor
    </div>
  @endif
</div>
