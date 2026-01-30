@php
    $headline = get_sub_field('headline');
    $intro = get_sub_field('intro');
    $items = get_sub_field('items');
    $columns = get_sub_field('columns') ?: '3';

    $gridCols = match($columns) {
        '2' => 'md:grid-cols-2',
        '4' => 'md:grid-cols-2 lg:grid-cols-4',
        default => 'md:grid-cols-3',
    };
@endphp

<section class="py-16 md:py-24 bg-white">
    <div class="container">
        @if($headline || $intro)
        <div class="max-w-3xl mx-auto text-center mb-12 md:mb-16">
            @if($headline)
                <h2 class="text-3xl md:text-4xl font-bold mb-4 font-heading">{{ $headline }}</h2>
            @endif
            @if($intro)
                <div class="prose prose-lg mx-auto text-gray-600">
                    <p>{{ $intro }}</p>
                </div>
            @endif
        </div>
        @endif

        @if($items)
        <div class="grid grid-cols-1 {{ $gridCols }} gap-8 lg:gap-12">
            @foreach($items as $item)
                <div class="flex flex-col items-start h-full group">
                    @if($item['icon'])
                        <div class="text-primary mb-5 w-12 h-12 flex items-center justify-center text-4xl group-hover:scale-110 transition-transform duration-300">
                           {{-- If it contains <svg, render as raw, otherwise as class --}}
                           @if(str_contains($item['icon'], '<svg'))
                                {!! $item['icon'] !!}
                           @else
                                <i class="{{ $item['icon'] }}"></i>
                           @endif
                        </div>
                    @endif
                    
                    <h3 class="text-xl font-bold mb-3 font-heading group-hover:text-primary transition-colors">{{ $item['title'] }}</h3>
                    
                    @if($item['text'])
                        <p class="text-gray-600 mb-4 flex-grow">{{ $item['text'] }}</p>
                    @endif

                    @if(!empty($item['link']))
                        <a href="{{ $item['link'] }}" class="text-primary font-semibold hover:text-accent inline-flex items-center mt-auto">
                            Read More 
                            <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                        </a>
                    @endif
                </div>
            @endforeach
        </div>
        @endif
    </div>
</section>
