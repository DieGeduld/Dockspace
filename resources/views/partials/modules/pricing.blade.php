@php
    $headline = get_sub_field('headline');
    $packages = get_sub_field('packages');
@endphp

@if($packages)
<section class="py-16 md:py-24 bg-gray-50">
    <div class="container">
        @if($headline)
            <div class="text-center max-w-3xl mx-auto mb-16">
                <h2 class="text-3xl md:text-5xl font-bold font-heading">{{ $headline }}</h2>
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 items-start">
            @foreach($packages as $pkg)
                @php
                    $isHighlight = $pkg['highlight'];
                @endphp
                <div class="relative bg-white rounded-2xl transition-transform hover:-translate-y-1 
                    {{ $isHighlight ? 'shadow-2xl ring-2 ring-primary scale-105 z-10' : 'shadow-lg border border-gray-100' }} 
                    flex flex-col p-8 h-full">
                    
                    @if($isHighlight)
                        <div class="absolute top-0 right-0 left-0 -mt-4 flex justify-center">
                            <span class="bg-primary text-white text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wide">Best Value</span>
                        </div>
                    @endif

                    <h3 class="text-xl font-semibold mb-2">{{ $pkg['title'] }}</h3>
                    <div class="text-4xl font-bold text-gray-900 mb-6">{{ $pkg['price'] }}</div>

                    @if($pkg['features'])
                        @php $features = explode("\n", $pkg['features']); @endphp
                        <ul class="space-y-4 mb-8 flex-grow">
                            @foreach($features as $feature)
                                <li class="flex items-start text-gray-600">
                                    <svg class="w-5 h-5 text-green-500 mr-2 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                    <span class="text-sm">{{ trim($feature) }}</span>
                                </li>
                            @endforeach
                        </ul>
                    @endif

                    @if(!empty($pkg['cta_link']))
                        <a href="{{ $pkg['cta_link'] }}" class="btn w-full justify-center 
                           {{ $isHighlight ? 'bg-primary text-white hover:bg-opacity-90' : 'bg-gray-100 text-gray-800 hover:bg-gray-200' }}">
                            {{ $pkg['cta_label'] }}
                        </a>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif
