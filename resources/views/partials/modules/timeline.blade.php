@php
  $headline = get_sub_field('headline');
  $items = get_sub_field('items');
@endphp

<section class="module-timeline py-16 md:py-24">
  <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
    
    @if($headline)
      <h2 class="text-2xl md:text-3xl font-semibold mb-12 text-center">
        {{ $headline }}
      </h2>
    @endif
    
    @if($items)
      <div class="relative">
        {{-- Vertical Line --}}
        <div class="absolute left-4 md:left-1/2 top-0 bottom-0 w-0.5 bg-gray-200 md:-translate-x-1/2"></div>
        
        @foreach($items as $index => $item)
          @php
            $isEven = $index % 2 === 0;
            $isHighlight = $item['highlight'] ?? false;
            $isLast = $index === count($items) - 1;
          @endphp
          
          <div class="timeline-item relative flex items-start {{ !$isLast ? 'mb-12 md:mb-16' : '' }}">
            <div class="flex flex-col {{ $isEven ? 'md:flex-row' : 'md:flex-row-reverse' }} md:items-center w-full">
              
              {{-- Dot --}}
              <div class="absolute left-4 md:left-1/2 {{ $isHighlight ? 'w-5 h-5 ring-4 ring-gray-100' : 'w-4 h-4' }} bg-boxx-gray rounded-full -translate-x-1/2 mt-1.5 z-10"></div>
              
              {{-- Content --}}
              <div class="ml-12 md:ml-0 md:w-1/2 {{ $isEven ? 'md:pr-12 md:text-right' : 'md:pl-12 md:text-left' }}">
                @if($item['year'])
                  <div class="text-sm text-gray-500 mb-1">{{ $item['year'] }}</div>
                @endif
                
                @if($item['title'])
                  <h3 class="font-semibold text-lg mb-2">{{ $item['title'] }}</h3>
                @endif
                
                @if($item['content'])
                  <p class="text-gray-600 text-sm">{{ $item['content'] }}</p>
                @endif
              </div>
              
              {{-- Image (Desktop only) --}}
              <div class="hidden md:block md:w-1/2 {{ $isEven ? 'md:pl-12' : 'md:pr-12' }}">
                @if($item['image'])
                  <div class="bg-gray-200 h-32 rounded-lg overflow-hidden">
                    <img 
                      src="{{ $item['image']['sizes']['medium'] ?? $item['image']['url'] }}" 
                      alt="{{ $item['title'] }}"
                      class="w-full h-full object-cover"
                      loading="lazy"
                    >
                  </div>
                @else
                  <div class="bg-gray-200 h-32 rounded-lg flex items-center justify-center">
                    <span class="text-gray-400 text-xs">Bild {{ $item['year'] }}</span>
                  </div>
                @endif
              </div>
              
            </div>
          </div>
        @endforeach
        
      </div>
    @endif
    
  </div>
</section>
