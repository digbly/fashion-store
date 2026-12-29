@php
    $data = $block['data'] ?? [];
    $url = (string) (theme_setting('lookbook_url') ?: '/collections/all');
@endphp
<section class="bg-ink py-16 text-paper sm:py-24">
    <div class="shell grid gap-5 lg:grid-cols-12">
        <div class="flex flex-col justify-center lg:col-span-4 lg:pr-8">
            @if (! empty($data['title']))
                <h2 class="display text-5xl leading-none sm:text-6xl">{{ $data['title'] }}</h2>
            @endif
            @if (! empty($data['description']))
                <p class="mt-5 text-sm leading-7 text-paper/70">{{ $data['description'] }}</p>
            @endif
            <div class="mt-8">
                <a href="{{ str_starts_with($url, 'http') ? $url : home_url(ltrim($url, '/')) }}" class="btn btn-light">{{ __('frontend.lookbook_cta') }}</a>
            </div>
        </div>
        <img src="{{ $themeImage('lookbook_image_1') }}" alt="" loading="lazy" class="aspect-[3/4] w-full object-cover lg:col-span-4">
        <div class="grid grid-cols-2 gap-5 lg:col-span-4 lg:grid-cols-1">
            <img src="{{ $themeImage('lookbook_image_2') }}" alt="" loading="lazy" class="aspect-[4/3] h-full w-full object-cover">
            <img src="{{ $themeImage('lookbook_image_3') }}" alt="" loading="lazy" class="aspect-[4/3] h-full w-full object-cover">
        </div>
    </div>
</section>
