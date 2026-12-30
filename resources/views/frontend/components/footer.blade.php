@php
    $description = (string) (setting('description') ?? '');
    $phone = (string) theme_setting('phone');
    $email = (string) theme_setting('email');
    $address = (string) theme_setting('address');
    $hours = (string) theme_setting('opening_hours');
    $socials = array_filter([
        'Instagram' => (string) theme_setting('social_instagram'),
        'Facebook' => (string) theme_setting('social_facebook'),
        'TikTok' => (string) theme_setting('social_tiktok'),
        'Pinterest' => (string) theme_setting('social_pinterest'),
        'YouTube' => (string) theme_setting('social_youtube'),
    ], fn (string $url) => str_starts_with($url, 'http'));
@endphp
<footer class="mt-auto bg-ink text-paper">
    <div class="shell grid gap-10 py-16 sm:grid-cols-2 lg:grid-cols-[1.6fr_1fr_1fr_1fr_1.2fr]">
        <div class="sm:col-span-2 lg:col-span-1">
            <p class="display text-3xl uppercase tracking-[0.14em]">{{ $siteName }}</p>
            @if ($description !== '')
                <p class="mt-4 max-w-sm text-sm leading-7 text-paper/65">{{ $description }}</p>
            @endif
        </div>

        @foreach (['footer_shop' => $footerShopNav, 'footer_help' => $footerHelpNav, 'footer_about' => $footerAboutNav] as $key => $items)
            @if (! empty($items))
                <nav aria-label="{{ __('frontend.'.$key) }}">
                    <h2 class="mb-4 text-[11px] font-semibold uppercase tracking-[0.25em] text-paper/50">{{ __('frontend.'.$key) }}</h2>
                    <ul class="space-y-2.5 text-sm">
                        @foreach ($items as $item)
                            <li>@include('frontend.components.nav-link', ['item' => $item, 'class' => 'inline-flex min-h-6 min-w-6 items-center text-paper/80 hover:text-white hover:underline'])</li>
                        @endforeach
                    </ul>
                </nav>
            @endif
        @endforeach

        <div>
            <h2 class="mb-4 text-[11px] font-semibold uppercase tracking-[0.25em] text-paper/50">{{ __('frontend.footer_visit') }}</h2>
            <address class="space-y-2.5 text-sm not-italic text-paper/80">
                @if ($address !== '')<p>{{ $address }}</p>@endif
                @if ($hours !== '')<p>{{ $hours }}</p>@endif
                @if ($phone !== '')<p><a href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}" class="inline-flex min-h-6 items-center hover:underline">{{ $phone }}</a></p>@endif
                @if ($email !== '')<p><a href="mailto:{{ $email }}" class="inline-flex min-h-6 items-center hover:underline">{{ $email }}</a></p>@endif
            </address>
            @if ($socials !== [])
                <ul class="mt-5 flex flex-wrap gap-x-4 gap-y-2 text-xs uppercase tracking-widest" aria-label="{{ __('frontend.follow_us') }}">
                    @foreach ($socials as $network => $url)
                        <li><a href="{{ $url }}" target="_blank" rel="noreferrer" class="inline-flex min-h-6 items-center border-b border-paper/40 pb-0.5 hover:border-paper">{{ $network }}</a></li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>

    <div class="border-t border-paper/15">
        <div class="shell flex flex-wrap items-center justify-between gap-3 py-5 text-xs text-paper/50">
            <p>&copy; {{ now()->year }} {{ $siteName }}. {{ __('frontend.all_rights_reserved') }}</p>
            <a href="#main-content" class="inline-flex min-h-6 items-center uppercase tracking-widest hover:text-paper">{{ __('frontend.back_to_top') }} &uarr;</a>
        </div>
    </div>
</footer>
