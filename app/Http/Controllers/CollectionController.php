<?php

namespace App\Http\Controllers;

use App\Support\CatalogQuery;
use App\Support\CategoryPresenter;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Modules\Ecommerce\Models\Category;

class CollectionController extends FrontendController
{
    public function __construct(protected CatalogQuery $catalog) {}

    /**
     * `/collections/all` lists every published product.
     */
    public function all(Request $request): View|RedirectResponse
    {
        return app(ProductController::class)->index($request);
    }

    /**
     * A product category with its products and filters.
     */
    public function show(string $slug, Request $request): View|RedirectResponse
    {
        if ($canonical = $this->catalog->canonicalUrl($request)) {
            return redirect()->to($canonical);
        }

        $category = Category::query()
            ->with('translations')
            ->whereHas('translations', fn (Builder $builder) => $builder->where('slug', $slug))
            ->firstOrFail();

        $card = CategoryPresenter::card($category);
        $products = $this->catalog->paginate($request, $slug, (int) config('frontend.per_page', 12));

        return $this->render('frontend.pages.catalog', [
            'heading' => $card['name'],
            'subheading' => $card['description'],
            'category' => $card,
            'products' => $products->toArray(),
            'categories' => CategoryPresenter::all(),
            'brands' => $this->catalog->brands(),
            'sizes' => $this->catalog->optionValues('Size'),
            'colors' => $this->catalog->optionValues('Color'),
            'filters' => [
                'q' => (string) $request->query('q', ''),
                'category' => $slug,
                'brand' => (string) $request->query('brand', ''),
                'min_price' => (string) $request->query('min_price', ''),
                'max_price' => (string) $request->query('max_price', ''),
                'size' => (string) $request->query('size', ''),
                'color' => (string) $request->query('color', ''),
                'sort' => (string) $request->query('sort', 'newest'),
                'sale' => (string) $request->query('sale', ''),
                'in_stock' => (string) $request->query('in_stock', ''),
            ],
            'sorts' => [
                'newest' => __('frontend.sort_newest'),
                'price_asc' => __('frontend.sort_price_asc'),
                'price_desc' => __('frontend.sort_price_desc'),
                'name' => __('frontend.sort_name'),
                'popular' => __('frontend.sort_popular'),
            ],
            'baseUrl' => $card['url'],
        ]);
    }
}
