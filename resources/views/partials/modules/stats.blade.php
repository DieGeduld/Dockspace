@php
  $headline = get_sub_field('headline');
  $items = get_sub_field('items');
  $background = get_sub_field('background') ?: 'dark';
  $animate = get_sub_field('animate');
  
  $bg_classes = match($background) {
    'dark' => 'bg-boxx-gray text-white',
    'light' => 'bg-boxx-light text-boxx-gray',
    'primary' => 'bg-primary text-white',
    default => 'bg-boxx-gray text-white'
  };
  
  $label_classes = match($background) {
    'dark' => 'text-white/70',
    'light' => 'text-gray-600',
    'primary' => 'text-white/70',
    default => 'text-white/70'
  };
  
  $columns = count($items ?? []);
  $grid_class = match(true) {
    $columns <= 2 => 'grid-cols-2',
    $columns === 3 => 'grid-cols-2 md:grid-cols-3',
    $columns >= 4 => 'grid-cols-2 md:grid-cols-4',
    default => 'grid-cols-2 md:grid-cols-4'
  };
@endphp

<section class="module-stats py-16 md:py-24 {{ $bg_classes }}">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    
    @if($headline)
      <h2 class="text-2xl md:text-3xl font-semibold mb-12 text-center">
        {{ $headline }}
      </h2>
    @endif
    
    @if($items)
      <div class="grid {{ $grid_class }} gap-8 md:gap-12 text-center">
        @foreach($items as $item)
          <div class="stat-item">
            <div 
              class="text-4xl md:text-5xl font-bold mb-2"
              @if($animate) data-counter="{{ preg_replace('/[^0-9]/', '', $item['value']) }}" @endif
            >
              {{ $item['value'] }}
            </div>
            <div class="{{ $label_classes }} text-sm md:text-base">
              {{ $item['label'] }}
            </div>
          </div>
        @endforeach
      </div>
    @endif
    
  </div>
</section>
