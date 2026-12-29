@extends('frontend.layout')

@section('title'){{ $heading }}@endsection

@section('content')
    <div class="shell max-w-3xl py-14">
        <p class="eyebrow">{{ $heading }}</p>
        <h1 class="display mt-3 text-5xl">{{ __('frontend.thank_you_order') }}</h1>

        <dl class="mt-8 grid gap-4 border-y border-line py-6 text-sm sm:grid-cols-3">
            <div><dt class="field-label">{{ __('frontend.order_number') }}</dt><dd class="font-semibold">{{ $order['number'] }}</dd></div>
            <div><dt class="field-label">{{ __('frontend.order_status') }}</dt><dd>{{ $order['status_label'] }}</dd></div>
            <div><dt class="field-label">{{ __('frontend.payment_status') }}</dt><dd>{{ $order['payment_status_label'] }}</dd></div>
        </dl>

        @if (! empty($instructions))
            <div class="mt-6 bg-sand p-5 text-sm">
                <h2 class="field-label">{{ __('frontend.payment_instructions') }} — {{ $order['payment_method_name'] }}</h2>
                <p class="whitespace-pre-line">{{ $instructions }}</p>
            </div>
        @endif

        <h2 class="display mt-10 text-3xl">{{ __('frontend.order_details') }}</h2>
        <ul class="mt-4 divide-y divide-line">
            @foreach ($order['items'] as $item)
                <li class="flex justify-between gap-4 py-3 text-sm">
                    <span>{{ $item['name'] }} <span class="text-stone">{{ $item['variant_label'] }} &times; {{ $item['quantity'] }}</span></span>
                    <span class="tabular-nums">{{ $item['total_formatted'] }}</span>
                </li>
            @endforeach
        </ul>

        <dl class="mt-4 space-y-2 border-t border-ink pt-4 text-sm">
            <div class="flex justify-between"><dt>{{ __('frontend.subtotal') }}</dt><dd>{{ $order['subtotal_formatted'] }}</dd></div>
            @if ($order['discount'] > 0)
                <div class="flex justify-between text-clay"><dt>{{ __('frontend.discount') }}</dt><dd>&minus;{{ $order['discount_formatted'] }}</dd></div>
            @endif
            <div class="flex justify-between"><dt>{{ __('frontend.shipping') }}</dt><dd>{{ $order['shipping_total_formatted'] }}</dd></div>
            @if ($order['tax_total'] > 0)
                <div class="flex justify-between"><dt>{{ __('frontend.tax') }}</dt><dd>{{ $order['tax_total_formatted'] }}</dd></div>
            @endif
            <div class="flex justify-between text-base font-semibold"><dt>{{ __('frontend.total') }}</dt><dd>{{ $order['total_formatted'] }}</dd></div>
        </dl>

        <h2 class="field-label mt-10">{{ __('frontend.shipped_to') }}</h2>
        <p class="text-sm leading-7">{{ $order['customer_name'] }}<br>{{ $order['customer_address'] }}<br>{{ $order['customer_phone'] }} &middot; {{ $order['customer_email'] }}</p>

        <a href="{{ home_url('collections/all') }}" class="btn btn-dark mt-10">{{ __('frontend.continue_shopping') }}</a>
    </div>
@endsection
