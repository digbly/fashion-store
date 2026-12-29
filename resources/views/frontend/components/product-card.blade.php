@php
    $singleVariant = $product['in_stock']
        && (int) $product['variants_count'] === 1
        && ! empty($product['default_variant_id'])
        && $product['default_variant_in_stock'];
@endphp
<article class="group flex h-full flex-col">
    <div class="relative overflow-hidden bg-sand">
        <a href="{{ $product['url'] }}" class="block aspect-[3/4]" aria-label="{{ $product['name'] }}">
            <img src="{{ $product['image']['url'] }}" alt="{{ $product['image']['alt'] }}" loading="lazy" decoding="async" class="absolute inset-0 h-full w-full object-cover transition duration-500 group-hover:scale-[1.03]">
            @if (! empty($product['hover_image']))
                <img src="{{ $product['hover_image']['url'] }}" alt="" aria-hidden="true" loading="lazy" class="absolute inset-0 h-full w-full object-cover opacity-0 transition-opacity duration-500 group-hover:opacity-100">
            @endif
        </a>

        @if (! $product['in_stock'])
            <span class="absolute left-0 top-3 bg-paper px-3 py-1 text-[10px] font-semibold uppercase tracking-widest">{{ __('frontend.out_of_stock') }}</span>
        @elseif ($product['on_sale'])
            <span class="absolute left-0 top-3 bg-clay px-3 py-1 text-[10px] font-semibold tracking-widest text-white">&minus;{{ $product['discount_percent'] }}%</span>
        @endif

        @if ($product['in_stock'])
            <div class="absolute inset-x-3 bottom-3 hidden translate-y-2 opacity-0 transition group-focus-within:translate-y-0 group-focus-within:opacity-100 group-hover:translate-y-0 group-hover:opacity-100 lg:block">
                @if ($singleVariant)
                    <form action="{{ home_url('cart/items') }}" method="POST">
                        @csrf
                        <input type="hidden" name="variant_id" value="{{ $product['default_variant_id'] }}">
                        <button type="submit" class="btn btn-light w-full !py-3">{{ __('frontend.add_to_cart') }}</button>
                    </form>
                @else
                    <a href="{{ $product['url'] }}" class="btn btn-light w-full !py-3">{{ __('frontend.choose_options') }}</a>
                @endif
            </div>
        @endif
    </div>

    <div class="pt-3">
        <h3 class="text-sm leading-6"><a href="{{ $product['url'] }}" class="hover:text-clay">{{ $product['name'] }}</a></h3>
        <p class="mt-0.5 flex flex-wrap items-baseline gap-x-2 text-sm tabular-nums">
            <span @class(['font-semibold', 'text-clay' => $product['on_sale']])>{{ $product['price_formatted'] }}</span>
            @if ($product['compare_price_formatted'])
                <span class="text-xs text-stone line-through">{{ $product['compare_price_formatted'] }}</span>
            @endif
        </p>
        @if (count($product['colors']) > 0)
            <ul class="mt-2 flex gap-1.5">
                @foreach ($product['colors'] as $swatch)
                    <li class="relative h-3 w-3 rounded-full border border-ink/20" style="background-color: {{ $swatch['hex'] }}" title="{{ $swatch['label'] }}"><span class="sr-only">{{ $swatch['label'] }}</span></li>
                @endforeach
            </ul>
        @endif
    </div>
</article>
