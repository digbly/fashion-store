@extends('frontend.layout')

@section('title'){{ $heading }}@endsection

@section('content')
    @include('frontend.components.page-header', ['title' => $heading])

    <div class="shell py-10">
        @if (empty($cartSummary['items']))
            <div class="py-16 text-center">
                <p class="display text-4xl">{{ __('frontend.cart_empty') }}</p>
                <p class="mt-3 text-sm text-stone">{{ __('frontend.cart_empty_description') }}</p>
                <a href="{{ home_url('collections/all') }}" class="btn btn-dark mt-7">{{ __('frontend.continue_shopping') }}</a>
            </div>
        @else
            <div class="grid gap-10 lg:grid-cols-[minmax(0,1fr)_360px]">
                <ul class="divide-y divide-line border-b border-line">
                    @foreach ($cartSummary['items'] as $item)
                        <li class="flex gap-4 py-6 first:pt-0 sm:gap-6">
                            <a href="{{ $item['url'] }}" class="w-24 shrink-0 sm:w-32">
                                <img src="{{ $item['image']['thumb'] }}" alt="{{ $item['image']['alt'] }}" class="aspect-[3/4] w-full bg-sand object-cover">
                            </a>
                            <div class="flex min-w-0 flex-1 flex-col">
                                <div class="flex justify-between gap-3">
                                    <h2 class="display text-xl sm:text-2xl"><a href="{{ $item['url'] }}" class="hover:text-clay">{{ $item['name'] }}</a></h2>
                                    <p class="shrink-0 text-sm font-semibold tabular-nums">{{ $item['line_total_formatted'] }}</p>
                                </div>
                                @if ($item['variant_label'])<p class="mt-1 text-xs text-stone">{{ $item['variant_label'] }}</p>@endif
                                <p class="mt-1 text-xs text-stone tabular-nums">{{ $item['unit_price_formatted'] }}</p>
                                <div class="mt-auto flex flex-wrap items-center gap-4 pt-3">
                                    <form action="{{ home_url('cart/items/'.$item['variant_id']) }}" method="POST" class="flex items-center gap-2">
                                        @csrf
                                        @method('PATCH')
                                        <label for="qty-{{ $item['variant_id'] }}" class="sr-only">{{ __('frontend.quantity') }}</label>
                                        <input id="qty-{{ $item['variant_id'] }}" type="number" name="quantity" min="0" max="99" value="{{ $item['quantity'] }}" class="field !w-20 !py-2 text-center">
                                        <button type="submit" class="link-underline inline-flex min-h-6 cursor-pointer items-center px-1 text-xs">{{ __('frontend.update_cart') }}</button>
                                    </form>
                                    <form action="{{ home_url('cart/items/'.$item['variant_id']) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex min-h-6 cursor-pointer items-center px-1 text-xs text-stone underline hover:text-clay">{{ __('frontend.remove') }}</button>
                                    </form>
                                </div>
                            </div>
                        </li>
                    @endforeach
                </ul>

                <aside class="self-start bg-white p-6 lg:sticky lg:top-28">
                    <h2 class="eyebrow mb-5">{{ __('frontend.order_summary') }}</h2>

                    @if ($cartSummary['coupon_code'])
                        <form action="{{ home_url('cart/coupon') }}" method="POST" class="mb-5 flex items-center justify-between border border-dashed border-ink px-3 py-2 text-sm">
                            @csrf
                            @method('DELETE')
                            <span class="font-semibold">{{ $cartSummary['coupon_code'] }}</span>
                            <button type="submit" class="inline-flex min-h-6 cursor-pointer items-center px-1 text-xs underline">{{ __('frontend.remove') }}</button>
                        </form>
                    @else
                        <form action="{{ home_url('cart/coupon') }}" method="POST" class="mb-5 flex gap-2">
                            @csrf
                            <label for="coupon" class="sr-only">{{ __('frontend.coupon_code') }}</label>
                            <input id="coupon" name="coupon_code" placeholder="{{ __('frontend.coupon_code') }}" class="field">
                            <button type="submit" class="btn btn-line !px-4">{{ __('frontend.apply_coupon') }}</button>
                        </form>
                    @endif
                    @if ($cartSummary['coupon_error'])
                        <p class="mb-4 text-xs text-clay" role="alert">{{ $cartSummary['coupon_error'] }}</p>
                    @endif

                    @include('frontend.components.totals', ['summary' => $cartSummary])
                    <a href="{{ home_url('checkout') }}" class="btn btn-dark mt-6 w-full">{{ __('frontend.proceed_to_checkout') }}</a>
                    <a href="{{ home_url('collections/all') }}" class="mt-4 inline-flex min-h-6 w-full items-center justify-center px-2 text-center text-xs underline">{{ __('frontend.continue_shopping') }}</a>
                </aside>
            </div>
        @endif
    </div>
@endsection
