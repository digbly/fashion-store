@php
    $data = $block['data'] ?? [];
    $video = trim((string) theme_setting('film_video_url'));
    $src = $video === '' || str_starts_with($video, 'http') ? $video : asset(ltrim($video, '/'));
    $credit = trim((string) theme_setting('film_credit'));
    $creditUrl = trim((string) theme_setting('film_credit_url'));
@endphp
@if ($src !== '')
    <section class="py-16 sm:py-24">
        @if (! empty($data['title']) || ! empty($data['description']))
            <div class="shell mb-8">
                @if (! empty($data['title']))
                    <h2 class="display text-4xl sm:text-5xl">{{ $data['title'] }}</h2>
                @endif
                @if (! empty($data['description']))
                    <p class="mt-4 max-w-lg text-base leading-8 text-stone">{{ $data['description'] }}</p>
                @endif
            </div>
        @endif
        <div class="relative bg-ink" x-data="{ playing: false }" x-init="if (! window.matchMedia('(prefers-reduced-motion: reduce)').matches) $refs.film.play().catch(() => {})">
            <video x-ref="film" x-on:play="playing = true" x-on:pause="playing = false" src="{{ $src }}" poster="{{ $themeImage('film_poster') }}" muted loop playsinline preload="metadata" class="aspect-[4/5] w-full object-cover sm:aspect-video lg:aspect-[1920/758]"></video>
            <button type="button" x-on:click="playing ? $refs.film.pause() : $refs.film.play()" class="absolute bottom-4 right-4 cursor-pointer border border-white/70 bg-ink/60 px-4 py-2 text-[11px] font-semibold uppercase tracking-[0.2em] text-white hover:bg-ink">
                <span x-show="! playing">{{ __('frontend.video_play') }}</span>
                <span x-show="playing" x-cloak>{{ __('frontend.video_pause') }}</span>
            </button>
        </div>
        @if ($credit !== '')
            <p class="shell mt-2 text-xs text-stone">
                @if ($creditUrl !== '')
                    <a href="{{ $creditUrl }}" target="_blank" rel="noreferrer" class="underline">{{ __('frontend.video_credit', ['credit' => $credit]) }}</a>
                @else
                    {{ __('frontend.video_credit', ['credit' => $credit]) }}
                @endif
            </p>
        @endif
    </section>
@endif
