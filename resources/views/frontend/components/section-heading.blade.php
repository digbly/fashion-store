<div class="mb-8 flex flex-wrap items-end justify-between gap-4">
    <div class="max-w-2xl">
        @if (! empty($title))
            <h2 class="display text-4xl sm:text-5xl">{{ $title }}</h2>
        @endif
        @if (! empty($description))
            <p class="mt-3 text-sm leading-7 text-stone">{{ $description }}</p>
        @endif
    </div>
    @if (! empty($url))
        <a href="{{ $url }}" class="link-underline inline-flex min-h-6 items-center text-[11px] font-semibold uppercase tracking-[0.2em]">{{ __('frontend.view_all') }}</a>
    @endif
</div>
