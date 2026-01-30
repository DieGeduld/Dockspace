@php
    $headline = get_sub_field('headline');
    $category_id = get_sub_field('category');
    $count = get_sub_field('count') ?: 3;
    $layout = get_sub_field('layout') ?: 'grid';

    $args = [
        'post_type' => 'post',
        'posts_per_page' => $count,
        'post_status' => 'publish',
    ];

    if ($category_id) {
        $args['cat'] = $category_id;
    }

    $query = new WP_Query($args);
@endphp

@if($query->have_posts())
<section class="py-16 md:py-24 bg-gray-50">
    <div class="container">
        @if($headline)
        <div class="flex justify-between items-end mb-12">
            <h2 class="text-3xl md:text-4xl font-bold font-heading">{{ $headline }}</h2>
            <a href="{{ get_permalink(get_option('page_for_posts')) }}" class="hidden md:inline-flex items-center font-medium hover:text-primary transition-colors">
                View All News &rarr;
            </a>
        </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @while($query->have_posts()) @php($query->the_post())
                <article class="bg-white rounded shadow-sm overflow-hidden hover:shadow-md transition-shadow group flex flex-col h-full">
                    @if(has_post_thumbnail())
                        <a href="{{ get_permalink() }}" class="block overflow-hidden h-48 sm:h-56 relative">
                            <img src="{{ get_the_post_thumbnail_url(null, 'medium_large') }}" alt="{{ get_the_title() }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                        </a>
                    @endif
                    
                    <div class="p-6 flex flex-col flex-grow">
                        <div class="text-sm text-gray-500 mb-2">
                            {{ get_the_date() }} &bull; {{ get_the_category_list(', ') }}
                        </div>
                        <h3 class="text-xl font-bold mb-3 font-heading leading-tight">
                            <a href="{{ get_permalink() }}" class="hover:text-primary transition-colors">{{ get_the_title() }}</a>
                        </h3>
                        <div class="text-gray-600 mb-4 flex-grow line-clamp-3">
                            {{ get_the_excerpt() }}
                        </div>
                        <a href="{{ get_permalink() }}" class="text-primary font-semibold hover:underline mt-auto">Read Article</a>
                    </div>
                </article>
            @endwhile
            @php(wp_reset_postdata())
        </div>
        
        <div class="mt-8 text-center md:hidden">
             <a href="{{ get_permalink(get_option('page_for_posts')) }}" class="btn">View All News</a>
        </div>
    </div>
</section>
@endif
