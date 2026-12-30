<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>@hasSection('title')@yield('title') | {{ $siteName }}@else{{ $siteName }}@endif</title>

        {{-- Pages, including 404, must still render before the assets are built. --}}
        @if (is_file(public_path('hot')) || is_file(public_path('build/manifest.json')))
            @vite(['resources/js/frontend.js'])
        @endif

        @stack('head')
    </head>
    <body x-data="{ menu: false, find: false, bag: false }" @keydown.escape.window="menu = find = bag = false" :class="{ 'overflow-hidden': menu || bag }">
        <a href="#main-content" class="sr-only focus:not-sr-only focus:absolute focus:left-2 focus:top-2 focus:z-[80] focus:bg-ink focus:px-4 focus:py-2 focus:text-paper">{{ __('frontend.skip_to_content') }}</a>

        <div class="flex min-h-screen flex-col">
            @include('frontend.components.header')

            @foreach (['success', 'error', 'warning'] as $type)
                @if (! empty($flash[$type]))
                    <div class="shell pt-4" aria-live="polite">
                        <div role="{{ $type === 'success' ? 'status' : 'alert' }}" class="flex flex-wrap items-center justify-between gap-3 border-l-2 bg-white px-5 py-3 text-sm {{ $type === 'success' ? 'border-ink' : 'border-clay text-clay-dark' }}">
                            <span>{{ $flash[$type] }}</span>
                            @if ($type === 'success' && ($cart['count'] ?? 0) > 0)
                                <a href="{{ home_url('cart') }}" class="link-underline inline-flex min-h-6 items-center text-xs font-semibold uppercase tracking-widest">{{ __('frontend.view_cart') }}</a>
                            @endif
                        </div>
                    </div>
                @endif
            @endforeach

            <main id="main-content" class="min-w-0 flex-1">
                @yield('content')

                @if (($showSidebar ?? false) && ! empty($sidebarWidgets))
                    <div class="shell py-12">
                        @include('frontend.components.sidebar', ['widgets' => $sidebarWidgets, 'grid' => true])
                    </div>
                @endif
            </main>

            @include('frontend.components.footer')
            @include('frontend.components.cart-drawer')
        </div>

        @stack('scripts')
    </body>
</html>
