@php
    $data = $block['data'] ?? [];
    $url = (string) (theme_setting('hero_cta_url') ?: '/collections/all');
    $href = str_starts_with($url, 'http') ? $url : home_url(ltrim($url, '/'));
@endphp
<section class="relative">
    <div class="grid h-[78svh] max-h-[860px] min-h-[520px] md:grid-cols-[1.35fr_1fr]">
        <img src="{{ $themeImage('hero_image') }}" alt="" fetchpriority="high" class="h-full min-h-0 w-full bg-sand object-cover">
        <img src="{{ $themeImage('hero_image_secondary') }}" alt="" class="hidden h-full min-h-0 w-full bg-sand object-cover md:block">
    </div>
    <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-ink/80 via-ink/10 to-transparent"></div>
    <div class="absolute inset-x-0 bottom-0">
        <div class="shell pb-10 text-white sm:pb-14">
            @if (! empty($data['title']))
                <h1 class="display max-w-4xl text-5xl leading-[0.98] sm:text-7xl lg:text-8xl">{{ $data['title'] }}</h1>
            @endif
            @if (! empty($data['description']))
                <p class="mt-5 max-w-md text-sm leading-7 text-white/85">{{ $data['description'] }}</p>
            @endif
            <div class="mt-7 flex flex-wrap gap-3">
                <a href="{{ $href }}" class="btn btn-light">{{ __('frontend.hero_cta') }}</a>
                <a href="{{ home_url('collections/all') }}?sort=newest" class="btn border-white text-white hover:bg-white hover:text-ink">{{ __('frontend.hero_secondary_cta') }}</a>
            </div>
        </div>
    </div>
</section>
@include('frontend.components.blocks.services')
