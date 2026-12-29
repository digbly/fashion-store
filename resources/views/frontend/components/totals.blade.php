<dl class="space-y-3 text-sm">
    <div class="flex justify-between gap-4"><dt class="text-stone">{{ __('frontend.subtotal') }}</dt><dd class="tabular-nums">{{ $summary['subtotal_formatted'] }}</dd></div>
    @if ((int) $summary['discount'] > 0)
        <div class="flex justify-between gap-4 text-clay"><dt>{{ __('frontend.discount') }}</dt><dd class="tabular-nums">&minus;{{ $summary['discount_formatted'] }}</dd></div>
    @endif
    <div class="flex justify-between gap-4"><dt class="text-stone">{{ __('frontend.shipping') }}</dt><dd class="text-stone">{{ __('frontend.shipping_later') }}</dd></div>
    <div class="flex justify-between gap-4 border-t border-ink pt-3 text-base font-semibold"><dt>{{ __('frontend.total') }}</dt><dd class="tabular-nums">{{ $summary['total_formatted'] }}</dd></div>
</dl>
