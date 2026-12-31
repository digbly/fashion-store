@php
    $count = (int) ($cart['count'] ?? 0);
    $topLink = 'inline-block min-w-6 whitespace-nowrap px-1 py-3 text-center text-[11px] font-semibold uppercase tracking-[0.2em] transition-colors hover:text-clay';
    $action = 'inline-flex h-10 cursor-pointer items-center justify-center gap-1.5 px-1.5 hover:text-clay';
@endphp

@if (! empty($announcementNav))
    <div class="bg-ink text-paper">
        <ul class="shell flex min-h-9 items-center justify-center gap-10 py-2 text-center text-[11px] uppercase tracking-[0.18em]">
            @foreach ($announcementNav as $item)
                <li @class(['hidden md:block' => ! $loop->first])>
                    @include('frontend.components.nav-link', ['item' => $item, 'class' => 'inline-flex min-h-6 items-center px-1 hover:underline'])
                </li>
            @endforeach
        </ul>
    </div>
@endif

<header class="sticky top-0 z-40 border-b border-line bg-paper/95 backdrop-blur">
    <div class="shell grid min-h-[72px] grid-cols-[1fr_auto_1fr] items-center gap-3">
        <div class="flex items-center">
            <button type="button" class="{{ $action }} -ml-1.5 lg:hidden" @click="menu = true" :aria-expanded="menu" aria-controls="mobile-menu" :aria-label="menu ? $el.dataset.closeLabel : $el.dataset.openLabel" data-open-label="{{ __('frontend.open_menu') }}" data-close-label="{{ __('frontend.close_menu') }}">
                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" aria-hidden="true"><path d="M3 7h18M3 12h12M3 17h18"/></svg>
            </button>

        </div>

        <a href="{{ home_url() }}" aria-label="{{ $siteName }}" class="justify-self-center">
            @include('frontend.components.logo')
        </a>

        <div class="flex items-center justify-end gap-1 sm:gap-3">
            @if (count($languages) > 1)
                <nav class="hidden items-center gap-2 text-[11px] font-semibold uppercase tracking-widest md:flex" aria-label="{{ __('frontend.language') }}">
                    @foreach ($languages as $language)
                        <a href="{{ $language['url'] }}" hreflang="{{ $language['code'] }}" title="{{ $language['name'] }}" @class(['inline-flex min-h-6 min-w-6 items-center justify-center px-1 border-b border-ink' => $language['active'], 'inline-flex min-h-6 min-w-6 items-center justify-center px-1 text-stone hover:text-clay' => ! $language['active']])>{{ $language['code'] }}</a>
                    @endforeach
                </nav>
            @endif

            <button type="button" class="{{ $action }}" @click="find = ! find; $nextTick(() => document.getElementById('header-search')?.focus())" :aria-expanded="find" aria-label="{{ __('frontend.search') }}">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/></svg>
            </button>

            @if (Route::has('login'))
                <a href="{{ home_url('login') }}" class="{{ $action }} !hidden sm:!inline-flex" aria-label="{{ __('frontend.login') }}">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21c1-5 15-5 16 0"/></svg>
                </a>
            @endif

            <button type="button" class="{{ $action }}" @click="bag = true" aria-label="{{ __('frontend.cart_title') }} ({{ __('frontend.cart_count', ['count' => $count]) }})">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M5 8h14l-1 13H6zM9 8V6a3 3 0 0 1 6 0v2"/></svg>
                <span class="text-xs font-semibold tabular-nums">{{ $count }}</span>
            </button>
        </div>
    </div>

            <nav class="shell hidden flex-wrap items-center justify-center gap-x-9 lg:flex" aria-label="{{ __('frontend.nav_primary') }}">
                @foreach ($navMenu as $item)
                    <div class="group">
                        @include('frontend.components.nav-link', ['item' => $item, 'class' => $topLink])

                        @if (! empty($item['children']))
                            <div class="invisible absolute inset-x-0 top-full border-y border-line bg-paper opacity-0 transition group-focus-within:visible group-focus-within:opacity-100 group-hover:visible group-hover:opacity-100">
                                <ul class="shell flex flex-wrap gap-x-14 gap-y-4 py-9">
                                    @foreach ($item['children'] as $child)
                                        <li class="min-w-40">
                                            @include('frontend.components.nav-link', ['item' => $child, 'class' => 'display text-2xl hover:text-clay'])
                                            @if (! empty($child['children']))
                                                <ul class="mt-3 space-y-2">
                                                    @foreach ($child['children'] as $leaf)
                                                        <li>@include('frontend.components.nav-link', ['item' => $leaf, 'class' => 'inline-flex min-h-6 items-center text-sm text-stone hover:text-clay'])</li>
                                                    @endforeach
                                                </ul>
                                            @endif
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    </div>
                @endforeach
            </nav>

    <div x-show="find" x-cloak x-transition class="border-t border-line">
        <div class="shell py-4">
            @include('frontend.components.search-form', ['id' => 'header-search'])
        </div>
    </div>
</header>

{{-- Mobile navigation drawer (outside the header so it can cover the viewport). --}}
<div x-show="menu" x-cloak x-data="focusTrap('menu')" @keydown.tab="trapTab($event)" tabindex="-1" id="mobile-menu" class="fixed inset-0 z-50 outline-none lg:hidden" role="dialog" aria-modal="true" aria-label="{{ __('frontend.menu') }}">
    <div class="absolute inset-0 bg-ink/50" @click="menu = false" aria-hidden="true"></div>
    <div class="absolute inset-y-0 left-0 flex w-[85vw] max-w-sm flex-col overflow-y-auto bg-paper px-6 py-5">
        <div class="mb-6 flex items-center justify-between">
            <span class="eyebrow">{{ __('frontend.menu') }}</span>
            <button type="button" data-autofocus class="inline-flex h-10 w-10 cursor-pointer items-center justify-center text-2xl leading-none" @click="menu = false" aria-label="{{ __('frontend.close') }}">&times;</button>
        </div>

        <ul class="divide-y divide-line">
            @foreach ($navMenu as $item)
                <li x-data="{ open: false }" class="py-3">
                    <div class="flex items-center justify-between gap-3">
                        @include('frontend.components.nav-link', ['item' => $item, 'class' => 'display text-2xl'])
                        @if (! empty($item['children']))
                            <button type="button" class="h-9 w-9 cursor-pointer text-xl" @click="open = ! open" :aria-expanded="open" :aria-label="open ? $el.dataset.collapseLabel : $el.dataset.expandLabel" data-expand-label="{{ __('frontend.expand_menu') }}: {{ $item['label'] }}" data-collapse-label="{{ __('frontend.collapse_menu') }}: {{ $item['label'] }}" x-text="open ? '−' : '+'">+</button>
                        @endif
                    </div>
                    @if (! empty($item['children']))
                        <ul x-show="open" x-cloak class="mt-2 space-y-2 pl-3">
                            @foreach ($item['children'] as $child)
                                <li>@include('frontend.components.nav-link', ['item' => $child, 'class' => 'block py-1 text-sm text-stone'])</li>
                            @endforeach
                        </ul>
                    @endif
                </li>
            @endforeach
        </ul>

        @if (count($languages) > 1)
            <div class="mt-8 flex gap-4 text-sm">
                @foreach ($languages as $language)
                    <a href="{{ $language['url'] }}" hreflang="{{ $language['code'] }}" @class(['inline-flex min-h-6 items-center border-b border-ink' => $language['active'], 'inline-flex min-h-6 items-center' => ! $language['active']])>{{ $language['name'] }}</a>
                @endforeach
            </div>
        @endif

        @if (Route::has('login'))
            <a href="{{ home_url('login') }}" class="btn btn-line mt-6">{{ __('frontend.login') }}</a>
        @endif
    </div>
</div>
