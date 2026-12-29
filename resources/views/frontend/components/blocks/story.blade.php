@php
    $data = $block['data'] ?? [];
    $url = (string) (theme_setting('story_url') ?: '/about');
@endphp
<section class="shell grid items-center gap-10 py-16 sm:py-24 md:grid-cols-2 lg:gap-24">
    <img src="{{ $themeImage('story_image') }}" alt="" loading="lazy" class="aspect-[5/4] w-full bg-sand object-cover">
    <div>
        @if (! empty($data['title']))
            <h2 class="display text-4xl sm:text-5xl">{{ $data['title'] }}</h2>
        @endif
        @if (! empty($data['description']))
            <p class="mt-6 max-w-lg text-base leading-8 text-stone">{{ $data['description'] }}</p>
        @endif
        <a href="{{ str_starts_with($url, 'http') ? $url : home_url(ltrim($url, '/')) }}" class="btn btn-line mt-8">{{ __('frontend.story_cta') }}</a>
    </div>
</section>
