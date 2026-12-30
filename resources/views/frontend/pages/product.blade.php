@extends('frontend.layout')

@section('title'){{ $product['name'] }}@endsection

@php
    $variants = $product['variants'];
    $options = count($variants) > 0 ? $product['options'] : [];
    $default = collect($variants)->firstWhere('in_stock', true) ?? ($variants[0] ?? null);
    $gallery = array_values($product['gallery']);
    $reviewCount = (int) $product['rating_count'];
@endphp

@section('content')
    <div class="shell py-4">
        <nav aria-label="{{ __('frontend.breadcrumb') }}" class="text-xs text-stone">
            <ol class="flex flex-wrap items-center gap-2">
                <li><a href="{{ home_url() }}" class="hover:text-clay">{{ __('frontend.home') }}</a></li>
                @if ($product['category_url'])
                    <li aria-hidden="true">/</li>
                    <li><a href="{{ $product['category_url'] }}" class="hover:text-clay">{{ $product['category_name'] }}</a></li>
                @endif
                <li aria-hidden="true">/</li>
                <li aria-current="page" class="text-ink">{{ $product['name'] }}</li>
            </ol>
        </nav>
    </div>

    <div
        class="shell grid gap-8 pb-16 lg:grid-cols-[minmax(0,1.45fr)_minmax(0,1fr)] lg:gap-14"
        x-data="{
            variants: {{ \Illuminate\Support\Js::from($variants) }},
            chosen: {{ \Illuminate\Support\Js::from((object) ($default['options'] ?? [])) }},
            fallbackId: {{ \Illuminate\Support\Js::from($default['id'] ?? null) }},
            qty: 1,
            get selected() {
                const names = Object.keys(this.chosen);
                if (names.length === 0) return this.variants.find((v) => v.id === this.fallbackId) || null;
                return this.variants.find((v) => names.every((name) => v.options[name] === this.chosen[name])) || null;
            },
            get canBuy() { return !! this.selected && this.selected.in_stock; },
            get maxQty() { return this.selected && this.selected.stock > 0 && ! this.selected.allow_backorder ? this.selected.stock : 99; },
            available(name, value) {
                return this.variants.some((v) => v.options[name] === value && v.in_stock);
            },
            choose(name, value) {
                const next = { ...this.chosen, [name]: value };
                const exact = this.variants.some((v) => v.in_stock && Object.keys(next).every((key) => v.options[key] === next[key]));
                const any = this.variants.find((v) => v.in_stock && v.options[name] === value);
                this.chosen = exact || ! any ? next : { ...any.options };
                this.qty = 1;
            },
        }"
    >
        {{-- Gallery: every image stacked on large screens, swipeable on small ones. --}}
        <div class="-mx-4 flex snap-x snap-mandatory gap-3 overflow-x-auto sm:-mx-8 lg:mx-0 lg:grid lg:grid-cols-2 lg:content-start lg:overflow-visible">
            @foreach ($gallery as $image)
                <img
                    src="{{ $image['url'] }}"
                    alt="{{ $image['alt'] }}"
                    @if (! $loop->first) loading="lazy" @endif
                    @class(['aspect-[3/4] w-full shrink-0 snap-center bg-sand object-cover', 'lg:col-span-2' => count($gallery) % 2 === 1 && $loop->first])
                >
            @endforeach
        </div>

        <div class="lg:sticky lg:top-28 lg:self-start">
            @if ($product['brand'])
                <p class="eyebrow">{{ $product['brand'] }}</p>
            @endif
            <h1 class="display mt-2 text-4xl leading-tight sm:text-5xl">{{ $product['name'] }}</h1>

            @if ($reviewCount > 0)
                <a href="#reviews" class="mt-3 inline-flex min-h-6 items-center gap-2 text-sm text-stone">
                    @include('frontend.components.rating', ['rating' => $product['rating_avg']])
                    {{ __('frontend.reviews_count', ['count' => $reviewCount]) }}
                </a>
            @endif

            <p class="mt-4 flex flex-wrap items-baseline gap-3 text-2xl tabular-nums">
                <span x-text="selected ? selected.price_formatted : {{ \Illuminate\Support\Js::from($product['price_formatted']) }}">{{ $default['price_formatted'] ?? $product['price_formatted'] }}</span>
                @if ($product['compare_price_formatted'])
                    <span class="text-base text-stone line-through" x-show="selected && selected.compare_price > selected.price" x-text="selected?.compare_price_formatted">{{ $product['compare_price_formatted'] }}</span>
                @endif
            </p>

            @if ($product['description'])
                <p class="mt-4 text-sm leading-7 text-stone">{{ $product['description'] }}</p>
            @endif

            @foreach ($options as $option)
                <fieldset class="mt-6">
                    <legend class="field-label">{{ $option['label'] }}</legend>
                    <div class="flex flex-wrap gap-2">
                        @foreach ($option['values'] as $value)
                            @php
                                $hex = $option['name'] === 'Color' ? \App\Support\ProductPresenter::swatch($value['value']) : null;
                                $args = \Illuminate\Support\Js::from($option['name']).', '.\Illuminate\Support\Js::from($value['value']);
                                $name = \Illuminate\Support\Js::from($option['name']);
                                $valueJs = \Illuminate\Support\Js::from($value['value']);
                            @endphp
                            <button
                                type="button"
                                @click="choose({{ $args }})"
                                :aria-pressed="chosen[{{ $name }}] === {{ $valueJs }}"
                                class="inline-flex min-w-12 cursor-pointer items-center justify-center gap-2 border px-4 py-2.5 text-sm"
                                :class="[chosen[{{ $name }}] === {{ $valueJs }} ? 'border-ink bg-white' : 'border-line', available({{ $args }}) ? '' : 'text-stone line-through']"
                            >
                                @if ($hex)
                                    <span class="h-4 w-4 rounded-full border border-ink/20" style="background-color: {{ $hex }}" aria-hidden="true"></span>
                                @endif
                                {{ $value['label'] }}
                            </button>
                        @endforeach
                    </div>
                </fieldset>
            @endforeach

            <p class="mt-5 text-xs uppercase tracking-widest" :class="canBuy ? 'text-stone' : 'text-clay'" aria-live="polite">
                <span x-show="! selected" x-cloak>{{ __('frontend.unavailable_combination') }}</span>
                <span x-show="selected && ! selected.in_stock" x-cloak>{{ __('frontend.out_of_stock') }}</span>
                <span x-show="canBuy && selected.stock > 0 && selected.stock <= 5 && ! selected.allow_backorder" x-cloak x-text="{{ \Illuminate\Support\Js::from(__('frontend.only_left')) }}.replace(':count', selected?.stock)"></span>
                <span x-show="canBuy && (selected.stock > 5 || selected.allow_backorder)">{{ $product['in_stock'] ? __('frontend.in_stock') : '' }}</span>
            </p>

            <form action="{{ home_url('cart/items') }}" method="POST" class="mt-4">
                @csrf
                <input type="hidden" name="variant_id" value="{{ $default['id'] ?? '' }}" :value="selected ? selected.id : ''">
                <div class="flex gap-3">
                    <label for="product-quantity" class="sr-only">{{ __('frontend.quantity') }}</label>
                    <input id="product-quantity" type="number" name="quantity" value="1" min="1" x-model.number="qty" :max="maxQty" class="field !w-20 text-center">
                    <button type="submit" class="btn btn-dark flex-1" :disabled="! canBuy" @disabled(! ($default['in_stock'] ?? false))>{{ __('frontend.add_to_cart') }}</button>
                </div>
                <button type="submit" name="buy_now" value="1" class="btn btn-line mt-3 w-full" :disabled="! canBuy" @disabled(! ($default['in_stock'] ?? false))>{{ __('frontend.buy_now') }}</button>
            </form>

            @if (! empty($helpNav))
                <ul class="mt-6 flex flex-wrap gap-x-6 gap-y-2 text-xs">
                    @foreach ($helpNav as $item)
                        <li>@include('frontend.components.nav-link', ['item' => $item, 'class' => 'inline-flex min-h-6 items-center underline underline-offset-4 hover:text-clay'])</li>
                    @endforeach
                </ul>
            @endif

            <div class="mt-8 border-t border-line">
                <details class="border-b border-line" open>
                    <summary class="cursor-pointer py-4 text-[11px] font-semibold uppercase tracking-[0.2em]">{{ __('frontend.product_description') }}</summary>
                    <div class="article-content pb-5">
                        @if ($product['content'])
                            {!! $product['content'] !!}
                        @else
                            <p>{{ __('frontend.no_description') }}</p>
                        @endif
                    </div>
                </details>
                <details class="border-b border-line">
                    <summary class="cursor-pointer py-4 text-[11px] font-semibold uppercase tracking-[0.2em]">{{ __('frontend.product_details') }}</summary>
                    <dl class="space-y-2 pb-5 text-sm">
                        @if (! empty($default['sku']))
                            <div class="flex gap-3"><dt class="w-32 text-stone">{{ __('frontend.sku') }}</dt><dd x-text="selected?.sku">{{ $default['sku'] }}</dd></div>
                        @endif
                        @foreach ($options as $option)
                            <div class="flex gap-3"><dt class="w-32 shrink-0 text-stone">{{ $option['label'] }}</dt><dd>{{ implode(', ', array_column($option['values'], 'label')) }}</dd></div>
                        @endforeach
                        @if ($product['category_name'])
                            <div class="flex gap-3"><dt class="w-32 text-stone">{{ __('frontend.category') }}</dt><dd>{{ $product['category_name'] }}</dd></div>
                        @endif
                    </dl>
                </details>
            </div>
        </div>
    </div>

    <section id="reviews" class="scroll-mt-24 border-t border-line">
        <div class="shell grid gap-10 py-16 lg:grid-cols-2 lg:gap-20">
            <div>
                <h2 class="display text-3xl">{{ __('frontend.customer_reviews') }} <span class="text-stone">({{ $reviewCount }})</span></h2>
                @if ($reviewStatus)
                    <p role="status" class="mt-4 border-l-2 border-ink bg-white px-4 py-3 text-sm">{{ $reviewStatus }}</p>
                @endif
                @forelse ($reviews as $review)
                    <article class="border-b border-line py-5">
                        <p class="flex flex-wrap items-center gap-3 text-sm">
                            @include('frontend.components.rating', ['rating' => $review['rating']])
                            <span class="font-semibold">{{ $review['author'] }}</span>
                            @if ($review['created_at'])
                                <time class="text-xs text-stone" datetime="{{ $review['created_at'] }}">{{ \Illuminate\Support\Carbon::parse($review['created_at'])->translatedFormat('j M Y') }}</time>
                            @endif
                        </p>
                        @if ($review['title'])<h3 class="display mt-2 text-xl">{{ $review['title'] }}</h3>@endif
                        @if ($review['body'])<p class="mt-1 text-sm leading-7 text-stone">{{ $review['body'] }}</p>@endif
                    </article>
                @empty
                    <p class="mt-5 text-sm text-stone">{{ __('frontend.no_reviews') }}</p>
                @endforelse
            </div>

            <form action="{{ home_url('products/'.$product['id'].'/reviews') }}" method="POST" class="space-y-4">
                @csrf
                <h3 class="eyebrow">{{ __('frontend.write_review') }}</h3>
                <div>
                    <label for="review-rating" class="field-label">{{ __('frontend.rating') }}</label>
                    <select id="review-rating" name="rating" class="field" required>
                        @for ($star = 5; $star >= 1; $star--)
                            <option value="{{ $star }}" @selected((int) old('rating', 5) === $star)>{{ str_repeat('★', $star) }} ({{ $star }}/5)</option>
                        @endfor
                    </select>
                </div>
                <div>
                    <label for="review-title" class="field-label">{{ __('frontend.review_title') }}</label>
                    <input id="review-title" name="title" maxlength="180" value="{{ old('title') }}" class="field">
                </div>
                <div>
                    <label for="review-body" class="field-label">{{ __('frontend.review_body') }}</label>
                    <textarea id="review-body" name="body" rows="4" maxlength="2000" class="field">{{ old('body') }}</textarea>
                </div>
                <button type="submit" class="btn btn-dark">{{ __('frontend.submit_review') }}</button>
                <p class="text-xs text-stone">{{ __('frontend.review_moderated') }}</p>
            </form>
        </div>
    </section>

    @foreach (['upsell_products' => $product['upsells'], 'related_products' => array_slice($product['related'], 0, 4)] as $key => $items)
        @if (count($items) > 0)
            <section class="shell border-t border-line py-16">
                @include('frontend.components.section-heading', ['title' => __('frontend.'.$key)])
                @include('frontend.components.product-grid', ['products' => $items])
            </section>
        @endif
    @endforeach
@endsection
