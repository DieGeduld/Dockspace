{{--
  Template Name: Flexible Content
--}}

@extends('layouts.app')

@section('content')
  @while(have_posts()) @php(the_post())
    
    @if(have_rows('modules'))
      @while(have_rows('modules')) @php(the_row())
        
        @switch(get_row_layout())
          @case('hero')
            @include('partials.modules.hero')
            @break
            
          @case('text_image')
            @include('partials.modules.text-image')
            @break
            
          @case('banner_quote')
            @include('partials.modules.banner-quote')
            @break
            
          @case('gallery')
            @include('partials.modules.gallery')
            @break
            
          @case('map')
            @include('partials.modules.map')
            @break
            
          @case('stats')
            @include('partials.modules.stats')
            @break
            
          @case('testimonials')
            @include('partials.modules.testimonials')
            @break
            
          @case('timeline')
            @include('partials.modules.timeline')
            @break
            
          @case('faq')
            @include('partials.modules.faq')
            @break
            
          @case('contact_form')
            @include('partials.modules.contact-form')
            @break
            
          @case('divider')
            @include('partials.modules.divider')
            @break

          @case('features_grid')
            @include('partials.modules.features-grid')
            @break

          @case('blog_feed')
            @include('partials.modules.blog-feed')
            @break

          @case('logo_grid')
            @include('partials.modules.logo-grid')
            @break

          @case('pricing')
            @include('partials.modules.pricing')
            @break

          @case('team')
            @include('partials.modules.team')
            @break

          @case('video_popup')
            @include('partials.modules.video-popup')
            @break

          @case('cta_strip')
            @include('partials.modules.cta-strip')
            @break
            
        @endswitch
        
      @endwhile
    @endif
    
  @endwhile
@endsection
