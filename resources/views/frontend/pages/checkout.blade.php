@extends('frontend.layout')

@section('title'){{ $heading }}@endsection

@section('content')
    @include('frontend.components.page-header', ['title' => $heading, 'crumbs' => [__('frontend.cart') => home_url('cart')]])

    <form action="{{ home_url('checkout') }}" method="POST" class="shell grid gap-10 py-10 lg:grid-cols-[minmax(0,1fr)_400px]">
        @csrf
        <div class="space-y-10">
            @if ($errors->any())
                <div role="alert" class="border-l-2 border-clay bg-white px-4 py-3 text-sm text-clay-dark">
                    <p class="font-semibold">{{ __('frontend.error') }}</p>
                    <ul class="mt-1 list-disc pl-5">
                        @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                    </ul>
                </div>
            @endif

            <fieldset class="grid gap-4 sm:grid-cols-2">
                <legend class="display mb-5 text-3xl">{{ __('frontend.billing_details') }}</legend>
                @foreach ([
                    ['customer_name', 'customer_name', 'text', 'name', true, auth()->user()?->name, 'sm:col-span-2'],
                    ['customer_email', 'customer_email', 'email', 'email', true, auth()->user()?->email, ''],
                    ['customer_phone', 'customer_phone', 'tel', 'tel', true, null, ''],
                    ['customer_address', 'customer_address', 'text', 'street-address', true, null, 'sm:col-span-2'],
                    ['shipping_city', 'city', 'text', 'address-level2', false, null, ''],
                    ['shipping_region', 'region', 'text', 'address-level1', false, null, ''],
                    ['shipping_postcode', 'postal_code', 'text', 'postal-code', false, null, ''],
                    ['shipping_country', 'country', 'text', 'country', false, $defaultCountry, ''],
                ] as [$field, $label, $type, $autocomplete, $required, $default, $span])
                    <div class="{{ $span }}">
                        <label for="{{ $field }}" class="field-label">{{ __('frontend.'.$label) }}@if ($required) *@endif</label>
                        <input id="{{ $field }}" type="{{ $type }}" name="{{ $field }}" value="{{ old($field, $default) }}" autocomplete="{{ $autocomplete }}" class="field" @required($required) @if ($field === 'shipping_country') maxlength="2" @endif>
                        @error($field)<p class="mt-1 text-xs text-clay">{{ $message }}</p>@enderror
                    </div>
                @endforeach
                <div class="sm:col-span-2">
                    <label for="note" class="field-label">{{ __('frontend.note') }}</label>
                    <textarea id="note" name="note" rows="3" placeholder="{{ __('frontend.note_placeholder') }}" class="field">{{ old('note') }}</textarea>
                </div>
            </fieldset>

            <fieldset>
                <legend class="display mb-5 text-3xl">{{ __('frontend.shipping_method') }}</legend>
                @forelse ($shippingRates as $rate)
                    <label class="mb-2 flex cursor-pointer items-center gap-3 border border-line bg-white/60 px-4 py-3.5 text-sm has-checked:border-ink">
                        <input type="radio" name="shipping_rate_id" value="{{ $rate['id'] }}" class="accent-ink" @checked(old('shipping_rate_id', $shippingRates[0]['id']) === $rate['id'])>
                        <span class="flex-1">{{ $rate['name'] }}</span>
                        <span class="tabular-nums">{{ $rate['amount_formatted'] }}</span>
                    </label>
                @empty
                    <p class="text-sm text-stone">{{ __('frontend.no_shipping_methods') }}</p>
                @endforelse
            </fieldset>

            <fieldset>
                <legend class="display mb-5 text-3xl">{{ __('frontend.payment_method') }}</legend>
                @forelse ($paymentMethods as $method)
                    <label class="mb-2 flex cursor-pointer gap-3 border border-line bg-white/60 px-4 py-3.5 text-sm has-checked:border-ink">
                        <input type="radio" name="payment_method_id" value="{{ $method['id'] }}" class="mt-1 accent-ink" @checked(old('payment_method_id', $paymentMethods[0]['id']) === $method['id'])>
                        <span>
                            <span class="block font-semibold">{{ $method['name'] }}</span>
                            @if ($method['instructions'])<span class="block text-xs text-stone">{{ $method['instructions'] }}</span>@endif
                        </span>
                    </label>
                @empty
                    <p class="text-sm text-clay">{{ __('frontend.no_payment_methods') }}</p>
                @endforelse
            </fieldset>
        </div>

        <aside class="self-start bg-white p-6 lg:sticky lg:top-28">
            <h2 class="eyebrow mb-5">{{ __('frontend.order_summary') }}</h2>
            <ul class="mb-5 space-y-4">
                @foreach ($cartSummary['items'] as $item)
                    <li class="flex gap-3 text-sm">
                        <img src="{{ $item['image']['thumb'] }}" alt="" class="aspect-[3/4] w-14 bg-sand object-cover">
                        <span class="min-w-0 flex-1">{{ $item['name'] }} <span class="text-stone">&times; {{ $item['quantity'] }}</span>
                            @if ($item['variant_label'])<span class="block text-xs text-stone">{{ $item['variant_label'] }}</span>@endif
                        </span>
                        <span class="tabular-nums">{{ $item['line_total_formatted'] }}</span>
                    </li>
                @endforeach
            </ul>
            @include('frontend.components.totals', ['summary' => $cartSummary])
            <button type="submit" class="btn btn-dark mt-6 w-full" @disabled(empty($paymentMethods))>{{ __('frontend.place_order') }}</button>
        </aside>
    </form>
@endsection
