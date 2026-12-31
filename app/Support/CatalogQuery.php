<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Modules\Ecommerce\Models\Category;
use Modules\Ecommerce\Models\Product;

/**
 * Filtering, sorting and pagination for the public product catalogue.
 */
class CatalogQuery
{
    public const SORTS = ['newest', 'price_asc', 'price_desc', 'name', 'popular'];

    /**
     * @return Builder<Product>
     */
    public function query(Request $request, ?string $categorySlug = null): Builder
    {
        $query = Product::query()
            ->published()
            ->with(['translations', 'variants', 'categories.translations']);

        $search = trim((string) $request->query('q', ''));

        if ($search !== '') {
            $query->whereHas('translations', fn (Builder $builder) => $builder
                ->where('name', 'like', "%{$search}%")
                ->orWhere('description', 'like', "%{$search}%")
                ->orWhere('content', 'like', "%{$search}%"));
        }

        $category = $categorySlug ?: $request->query('category');

        if (is_string($category) && $category !== '') {
            $categoryIds = $this->categoryIds($category);
            $query->whereHas('categories', fn (Builder $builder) => $builder->whereIn('ecommerce_categories.id', $categoryIds));
        }

        $brand = trim((string) $request->query('brand', ''));

        if ($brand !== '') {
            $query->where('brand', $brand);
        }

        $min = Price::fromInput($request->query('min_price'));

        if ($min !== null) {
            $query->whereHas('variants', fn (Builder $builder) => $builder->where('is_active', true)->where('price', '>=', $min));
        }

        $max = Price::fromInput($request->query('max_price'));

        if ($max !== null) {
            $query->whereHas('variants', fn (Builder $builder) => $builder->where('is_active', true)->where('price', '<=', $max));
        }

        foreach (['size' => 'Size', 'color' => 'Color'] as $parameter => $option) {
            $value = $request->query($parameter);

            if (is_string($value) && $value !== '') {
                $query->whereHas('variants', fn (Builder $builder) => $builder
                    ->where('is_active', true)
                    ->where('options->'.$option, $value));
            }
        }

        $onSale = $request->query('sale');

        if ($onSale === '1') {
            $query->whereHas('variants', fn (Builder $builder) => $builder
                ->where('is_active', true)
                ->whereNotNull('compare_at_price')
                ->whereColumn('compare_at_price', '>', 'price'));
        }

        $inStock = $request->query('in_stock');

        if ($inStock === '1') {
            $query->whereHas('variants', fn (Builder $builder) => $builder
                ->where('is_active', true)
                ->where(fn (Builder $inner) => $inner->where('stock', '>', 0)->orWhere('allow_backorder', true)));
        }

        $this->applySort($query, (string) $request->query('sort', 'newest'));

        return $query;
    }

    /**
     * Return a clean URL without empty filter parameters, or null when the
     * current query string is already canonical.
     */
    public function canonicalUrl(Request $request): ?string
    {
        $query = $request->query();
        $clean = array_filter($query, static fn (mixed $value): bool => $value !== null && ! (is_string($value) && trim($value) === ''));

        if (count($clean) === count($query)) {
            return null;
        }

        $queryString = http_build_query($clean);

        return $request->url().($queryString !== '' ? '?'.$queryString : '');
    }

    public function paginate(Request $request, ?string $categorySlug = null, int $perPage = 12): LengthAwarePaginator
    {
        return $this->query($request, $categorySlug)
            ->paginate($perPage)
            ->withQueryString()
            ->through(fn (Product $product) => ProductPresenter::card($product));
    }

    /**
     * @return list<string>
     */
    public function categoryIds(string $slug): array
    {
        $category = Category::query()
            ->with('translations')
            ->whereHas('translations', fn (Builder $builder) => $builder->where('slug', $slug))
            ->first();

        if ($category === null) {
            return [];
        }

        $ids = [$category->getKey()];
        $pending = [$category->getKey()];

        while ($pending !== []) {
            $children = Category::query()->whereIn('parent_id', $pending)->pluck('id')->all();
            $pending = array_values(array_diff($children, $ids));
            $ids = array_merge($ids, $pending);
        }

        return $ids;
    }

    /**
     * @return list<string>
     */
    public function brands(): array
    {
        return Product::query()
            ->published()
            ->whereNotNull('brand')
            ->where('brand', '!=', '')
            ->distinct()
            ->orderBy('brand')
            ->pluck('brand')
            ->all();
    }

    /**
     * Distinct values of a product option (e.g. "Size") across the catalogue,
     * keyed by stored value with the label of the current language.
     *
     * @return array<string, string>
     */
    public function optionValues(string $name): array
    {
        $values = [];

        foreach (Product::query()->published()->get(['id', 'options']) as $product) {
            foreach ($product->localizedOptions() as $option) {
                if ($option['name'] !== $name) {
                    continue;
                }

                foreach ($option['values'] as $value) {
                    $values[$value['value']] = $value['label'];
                }
            }
        }

        // Letter sizes first in wearing order, then numbers, then the rest.
        $order = ['XS', 'S', 'M', 'L', 'XL', 'XXL'];
        $rank = function (int|string $value) use ($order): array {
            $position = array_search((string) $value, $order, true);

            return match (true) {
                $position !== false => [0, $position],
                is_numeric($value) => [1, (float) $value],
                default => [2, (string) $value],
            };
        };

        uksort($values, fn (int|string $a, int|string $b): int => $rank($a) <=> $rank($b));

        return $values;
    }

    /**
     * @param  Builder<Product>  $query
     */
    protected function applySort(Builder $query, string $sort): void
    {
        match ($sort) {
            'price_asc' => $query->withMin(['variants as min_price' => fn (Builder $builder) => $builder->where('is_active', true)], 'price')
                ->orderBy('min_price')
                ->orderByDesc('created_at'),
            'price_desc' => $query->withMin(['variants as min_price' => fn (Builder $builder) => $builder->where('is_active', true)], 'price')
                ->orderByDesc('min_price')
                ->orderByDesc('created_at'),
            'name' => $query->orderByTranslation('name'),
            'popular' => $query->orderByDesc('rating_count')->orderByDesc('rating_avg')->latest(),
            default => $query->latest(),
        };
    }
}
