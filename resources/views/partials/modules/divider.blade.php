@php
  $style = get_sub_field('style') ?: 'line';
  $size = get_sub_field('size') ?: 'small';
  
  $padding_class = match($size) {
    'small' => 'py-4',
    'medium' => 'py-8',
    'large' => 'py-16',
    default => 'py-4'
  };
@endphp

<div class="module-divider {{ $padding_class }}">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    
    @switch($style)
      @case('line')
        <hr class="border-gray-200">
        @break
        
      @case('space')
        {{-- Just spacing, no visual element --}}
        @break
        
      @case('dots')
        <div class="flex justify-center space-x-2">
          <span class="w-2 h-2 bg-gray-300 rounded-full"></span>
          <span class="w-2 h-2 bg-gray-300 rounded-full"></span>
          <span class="w-2 h-2 bg-gray-300 rounded-full"></span>
        </div>
        @break
        
    @endswitch
    
  </div>
</div>
