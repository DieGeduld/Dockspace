@php
  $headline = get_sub_field('headline');
  $items = get_sub_field('items');
  $allow_multiple = get_sub_field('allow_multiple');
@endphp

<section class="module-faq py-16 md:py-24">
  <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
    
    @if($headline)
      <h2 class="text-2xl md:text-3xl font-semibold mb-10 text-center">
        {{ $headline }}
      </h2>
    @endif
    
    @if($items)
      <div 
        class="faq-container space-y-4"
        data-allow-multiple="{{ $allow_multiple ? 'true' : 'false' }}"
      >
        @foreach($items as $index => $item)
          <div class="faq-item border border-gray-200 rounded-lg">
            <button 
              class="faq-toggle w-full px-6 py-4 text-left flex justify-between items-center hover:bg-gray-50 transition-colors"
              aria-expanded="false"
              aria-controls="faq-content-{{ $index }}"
            >
              <span class="font-semibold pr-4">{{ $item['question'] }}</span>
              <svg class="faq-icon w-5 h-5 text-gray-500 transition-transform duration-200 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
              </svg>
            </button>
            <div 
              id="faq-content-{{ $index }}"
              class="faq-content hidden px-6 pb-4"
            >
              <div class="text-gray-600 prose prose-sm max-w-none">
                {!! $item['answer'] !!}
              </div>
            </div>
          </div>
        @endforeach
      </div>
    @endif
    
  </div>
</section>
