@if (! empty($siteLogo))
    <img src="{{ $siteLogo }}" alt="{{ $siteName }}" class="h-9 w-auto">
@else
    <span class="display whitespace-nowrap text-xl uppercase tracking-[0.18em] sm:text-2xl">{{ $siteName }}</span>
@endif
