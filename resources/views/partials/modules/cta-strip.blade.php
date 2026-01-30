@php
    $text = get_sub_field('text');
    $btn_label = get_sub_field('btn_label');
    $btn_link = get_sub_field('btn_link');
    $bg_style = get_sub_field('bg_style') ?: 'primary';

    $bgClass = match($bg_style) {
        'accent' => 'bg-accent text-white',
        'dark' => 'bg-gray-900 text-white',
        default => 'bg-primary text-white',
    };
@endphp

<section class="py-12 {{ $bgClass }}">
    <div class="container">
        <div class="flex flex-col md:flex-row items-center justify-between gap-6 text-center md:text-left">
            <h2 class="text-2xl md:text-3xl font-bold tracking-tight font-heading max-w-2xl">
                {{ $text }}
            </h2>
            
            @if($btn_link)
                <a href="{{ $btn_link }}" class="btn bg-white text-gray-900 hover:bg-gray-100 border-none shadow-lg shrink-0">
                    {{ $btn_label ?: 'Get Started' }}
                </a>
            @endif
        </div>
    </div>
</section>
