<div x-data="{
    open: false,
    submitFilters(event) {
        const params = new URLSearchParams();
        new FormData(event.target).forEach((value, key) => {
            const text = typeof value === 'string' ? value.trim() : '';
            if (text !== '') {
                params.append(key, text);
            }
        });
        const url = new URL(event.target.action, window.location.origin);
        url.search = params.toString();
        window.location.assign(url.toString());
    },
}">
    <button type="button" class="btn btn-line w-full lg:hidden" @click="open = ! open" :aria-expanded="open" aria-controls="product-filters">{{ __('frontend.filter_products') }}</button>

    <form id="product-filters" action="{{ home_url('collections/all') }}" method="GET" class="mt-5 hidden space-y-6 lg:mt-0 lg:block" :class="{ '!block': open }" @submit.prevent="submitFilters($event)">
        <div>
            <label for="filter-sort" class="field-label">{{ __('frontend.sort_by') }}</label>
            <select id="filter-sort" name="sort" class="field">
                @foreach ($sorts as $value => $label)
                    <option value="{{ $value }}" @selected($filters['sort'] === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="filter-q" class="field-label">{{ __('frontend.search') }}</label>
            <input id="filter-q" type="search" name="q" value="{{ $filters['q'] }}" class="field">
        </div>

        <div>
            <label for="filter-category" class="field-label">{{ __('frontend.category') }}</label>
            <select id="filter-category" name="category" class="field">
                <option value="">{{ __('frontend.all_categories') }}</option>
                @foreach ($categories as $item)
                    <option value="{{ $item['slug'] }}" @selected($filters['category'] === $item['slug'])>{{ $item['name'] }} ({{ $item['products_count'] }})</option>
                @endforeach
            </select>
        </div>

        @if (! empty($sizes))
            <fieldset>
                <legend class="field-label">{{ __('frontend.size') }}</legend>
                <div class="flex flex-wrap gap-1.5">
                    @foreach (['' => __('frontend.all_sizes')] + $sizes as $value => $label)
                        <label class="cursor-pointer border border-line px-3 py-1.5 text-xs has-checked:border-ink has-checked:bg-ink has-checked:text-paper has-focus-visible:ring-2 has-focus-visible:ring-clay">
                            <input type="radio" name="size" value="{{ $value }}" class="sr-only" @checked($filters['size'] === (string) $value)>{{ $label }}
                        </label>
                    @endforeach
                </div>
            </fieldset>
        @endif

        @if (! empty($colors))
            <div>
                <label for="filter-color" class="field-label">{{ __('frontend.color') }}</label>
                <select id="filter-color" name="color" class="field">
                    <option value="">{{ __('frontend.all_colors') }}</option>
                    @foreach ($colors as $value => $label)
                        <option value="{{ $value }}" @selected($filters['color'] === (string) $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
        @endif

        @if (! empty($brands))
            <div>
                <label for="filter-brand" class="field-label">{{ __('frontend.brand') }}</label>
                <select id="filter-brand" name="brand" class="field">
                    <option value="">{{ __('frontend.all_brands') }}</option>
                    @foreach ($brands as $brand)
                        <option value="{{ $brand }}" @selected($filters['brand'] === $brand)>{{ $brand }}</option>
                    @endforeach
                </select>
            </div>
        @endif

        <fieldset>
            <legend class="field-label">{{ __('frontend.price_range') }}</legend>
            <div class="grid grid-cols-2 gap-2">
                @foreach (['min_price', 'max_price'] as $name)
                    <input type="number" name="{{ $name }}" min="0" step="any" value="{{ $filters[$name] }}" placeholder="{{ __('frontend.'.$name) }}" aria-label="{{ __('frontend.'.$name) }}" class="field">
                @endforeach
            </div>
        </fieldset>

        <div class="space-y-2 text-sm">
            <label class="flex items-center gap-2.5"><input type="checkbox" name="sale" value="1" class="h-4 w-4 accent-ink" @checked($filters['sale'] === '1')>{{ __('frontend.on_sale_filter') }}</label>
            <label class="flex items-center gap-2.5"><input type="checkbox" name="in_stock" value="1" class="h-4 w-4 accent-ink" @checked($filters['in_stock'] === '1')>{{ __('frontend.in_stock_filter') }}</label>
        </div>

        <button type="submit" class="btn btn-dark w-full">{{ __('frontend.apply') }}</button>
        <a href="{{ $baseUrl }}" class="inline-flex min-h-6 w-full items-center justify-center text-center text-xs uppercase tracking-widest text-stone underline">{{ __('frontend.clear_filters') }}</a>
    </form>
</div>
