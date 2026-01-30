@php
    $headline = get_sub_field('headline');
    $logos = get_sub_field('logos');
    $grayscale = get_sub_field('grayscale');
@endphp

@if($logos)
<section class="py-12 md:py-20 bg-white border-t border-gray-100">
    <div class="container">
        @if($headline)
            <h2 class="text-center text-lg uppercase tracking-widest text-gray-400 font-semibold mb-8">{{ $headline }}</h2>
        @endif

        <div class="flex flex-wrap justify-center items-center gap-8 md:gap-12 lg:gap-16">
            @foreach($logos as $logo)
                <div class="w-32 md:w-40 h-20 flex items-center justify-center p-2 transition-all duration-300 {{ $grayscale ? 'grayscale opacity-75 hover:grayscale-0 hover:opacity-100' : '' }}">
                    <img src="{{ $logo['sizes']['medium'] ?? $logo['url'] }}" alt="{{ $logo['alt'] }}" class="max-h-12 w-auto object-contain">
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif
