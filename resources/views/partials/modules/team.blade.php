@php
    $headline = get_sub_field('headline');
    $members = get_sub_field('members');
@endphp

@if($members)
<section class="py-16 md:py-24 bg-white">
    <div class="container">
        @if($headline)
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-5xl font-bold font-heading">{{ $headline }}</h2>
            </div>
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 md:gap-12">
            @foreach($members as $member)
                <div class="group text-center">
                    <div class="relative w-40 h-40 mx-auto mb-6 rounded-full overflow-hidden shadow-lg border-4 border-gray-50">
                        @if($member['image'])
                            <img src="{{ $member['image']['sizes']['thumbnail'] ?? $member['image']['url'] }}" alt="{{ $member['name'] }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                        @else
                            <div class="w-full h-full bg-gray-200 flex items-center justify-center text-gray-400">
                                <svg class="w-12 h-12" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/></svg>
                            </div>
                        @endif
                    </div>
                    
                    <h3 class="text-xl font-bold text-gray-900 mb-1">{{ $member['name'] }}</h3>
                    <p class="text-primary font-medium mb-3">{{ $member['role'] }}</p>
                    
                    @if($member['email'])
                        <a href="mailto:{{ $member['email'] }}" class="text-gray-400 hover:text-primary transition-colors">
                            <span class="sr-only">Email</span>
                            <svg class="w-5 h-5 mx-auto" fill="currentColor" viewBox="0 0 20 20"><path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"/><path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"/></svg>
                        </a>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif
