@php
    $cover = get_sub_field('poster');
    $video_url = get_sub_field('video_url');
    $headline = get_sub_field('headline');
    
    // Simple embed logic
    $embed_url = $video_url;
    if (str_contains($video_url, 'youtube.com') || str_contains($video_url, 'youtu.be')) {
        // Extract ID and standardise
        preg_match('/(v=|youtu\.be\/)([^&]+)/', $video_url, $matches);
        $id = $matches[2] ?? '';
        $embed_url = "https://www.youtube.com/embed/$id?autoplay=1";
    } elseif (str_contains($video_url, 'vimeo.com')) {
        $id = (int) substr(parse_url($video_url, PHP_URL_PATH), 1);
        $embed_url = "https://player.vimeo.com/video/$id?autoplay=1";
    }
    
    $unique_id = 'vid-' . uniqid();
@endphp

<section class="py-12 md:py-20 bg-white">
    <div class="container">
        <div class="relative w-full aspect-video rounded-2xl overflow-hidden shadow-2xl group cursor-pointer" onclick="document.getElementById('{{ $unique_id }}').showModal()">
            @if($cover)
                <img src="{{ $cover['url'] }}" alt="Video Cover" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
            @else
                <div class="w-full h-full bg-gray-900"></div>
            @endif
            
            <div class="absolute inset-0 bg-black/30 group-hover:bg-black/40 transition-colors flex items-center justify-center">
                <div class="w-20 h-20 bg-white/20 backdrop-blur-sm rounded-full flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                    <div class="w-14 h-14 bg-white rounded-full flex items-center justify-center shadow-lg text-primary pl-1">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                    </div>
                </div>
            </div>

            @if($headline)
                <div class="absolute bottom-8 left-8 right-8 text-white z-10 pointer-events-none">
                    <h3 class="text-2xl md:text-3xl font-bold font-heading drop-shadow-md">{{ $headline }}</h3>
                </div>
            @endif
        </div>
    </div>
</section>

<!-- Native Dialog Modal -->
<dialog id="{{ $unique_id }}" class="p-0 bg-black backdrop:bg-black/90 w-full h-full max-w-full max-h-full m-0 fixed inset-0 z-50 overflow-hidden border-none text-white">
    <div class="w-full h-full flex items-center justify-center relative">
        <button onclick="document.getElementById('{{ $unique_id }}').close()" class="absolute top-4 right-4 z-50 text-white hover:text-gray-300 p-2 bg-black/50 rounded-full">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
        <div class="w-full max-w-6xl aspect-video mx-auto px-4">
            <iframe data-src="{{ $embed_url }}" src="" class="w-full h-full rounded shadow-lg" frameborder="0" allow="autoplay; fullscreen" allowfullscreen></iframe>
        </div>
    </div>
</dialog>

<script>
    (function(){
        const dialog = document.getElementById('{{ $unique_id }}');
        const iframe = dialog.querySelector('iframe');
        
        dialog.addEventListener('close', () => {
             iframe.src = ''; // Stop video on close
        });
        
        // Load iframe only when opened (using MutationObserver or just modifying the onclick above? simpler to add listener)
        // I will add a click listener to the trigger to load the src
        // But the trigger is defined above.
    })();
    // Add logic to load src on open
    document.getElementById('{{ $unique_id }}').addEventListener('click', (e) => {
        if (e.target.tagName === 'DIALOG') {
            e.target.close();
        }
    });

    // Helper to load src
    const trigger_{{ str_replace('-', '_', $unique_id) }} = document.querySelector('[onclick="document.getElementById(\'{{ $unique_id }}\').showModal()"]');
    trigger_{{ str_replace('-', '_', $unique_id) }}.addEventListener('click', () => {
        const d = document.getElementById('{{ $unique_id }}');
        const f = d.querySelector('iframe');
        if(!f.src) f.src = f.getAttribute('data-src');
    });
</script>
