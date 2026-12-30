@php
    $items = $cart['items'] ?? [];
@endphp
<div x-show="bag" x-cloak x-data="focusTrap('bag')" @keydown.tab="trapTab($event)" tabindex="-1" class="fixed inset-0 z-50 outline-none" role="dialog" aria-modal="true" aria-label="{{ __('frontend.cart_title') }}" data-cart-drawer>
    <div class="absolute inset-0 bg-ink/50" @click="bag = false" aria-hidden="true"></div>
    <aside class="absolute inset-y-0 right-0 flex w-full max-w-md flex-col bg-paper">
        <div class="flex items-center justify-between border-b border-line px-6 py-5">
            <h2 class="display text-2xl">{{ __('frontend.cart_title') }} <span class="text-stone">({{ (int) ($cart['count'] ?? 0) }})</span></h2>
            <button type="button" data-autofocus class="inline-flex h-10 w-10 cursor-pointer items-center justify-center text-3xl leading-none" @click="bag = false" aria-label="{{ __('frontend.close') }}">&times;</button>
        </div>

        @if ($items === [])
            <div class="flex flex-1 flex-col items-center justify-center gap-4 px-8 text-center">
                <p class="display text-3xl">{{ __('frontend.cart_empty') }}</p>
                <p class="text-sm text-stone">{{ __('frontend.cart_empty_description') }}</p>
                <a href="{{ home_url('collections/all') }}" class="btn btn-dark">{{ __('frontend.continue_shopping') }}</a>
            </div>
        @else
            <ul class="flex-1 divide-y divide-line overflow-y-auto px-6">
                @foreach ($items as $item)
                    <li class="flex gap-4 py-4">
                        <a href="{{ $item['url'] }}" class="w-20 shrink-0">
                            <img src="{{ $item['image']['thumb'] }}" alt="{{ $item['image']['alt'] }}" class="aspect-[3/4] w-full bg-sand object-cover" loading="lazy">
                        </a>
                        <div class="min-w-0 flex-1 text-sm">
                            <a href="{{ $item['url'] }}" class="inline-flex min-h-6 items-center font-medium hover:text-clay">{{ $item['name'] }}</a>
                            @if ($item['variant_label'])
                                <p class="mt-1 text-xs text-stone">{{ $item['variant_label'] }}</p>
                            @endif
                            <p class="mt-1 text-xs text-stone">{{ __('frontend.quantity') }}: {{ $item['quantity'] }}</p>
                        </div>
                        <p class="text-sm tabular-nums">{{ $item['line_total_formatted'] }}</p>
                    </li>
                @endforeach
            </ul>
            <div class="border-t border-line px-6 py-5">
                <div class="flex justify-between text-sm font-semibold">
                    <span>{{ __('frontend.total') }}</span>
                    <span class="tabular-nums">{{ $cart['total_formatted'] }}</span>
                </div>
                <div class="mt-4 grid grid-cols-2 gap-3">
                    <a href="{{ home_url('cart') }}" class="btn btn-line !px-3">{{ __('frontend.view_cart') }}</a>
                    <a href="{{ home_url('checkout') }}" class="btn btn-dark !px-3">{{ __('frontend.checkout') }}</a>
                </div>
            </div>
        @endif
    </aside>
</div>
