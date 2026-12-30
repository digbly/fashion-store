<?php

namespace App\Providers;

use App\Support\BrandData;
use App\Support\CartManager;
use App\Support\CategoryPresenter;
use App\Support\MenuSources\CategoryMenuSource;
use App\Support\MenuSources\ProductMenuSource;
use App\Support\NavigationData;
use App\Support\PostPresenter;
use App\Support\ProductPresenter;
use App\Support\SidebarData;
use App\Support\SwitcherData;
use App\Support\ThemeMedia;
use Digbly\Core\Blog\Models\Post;
use Digbly\Core\Facades\Customize;
use Digbly\Core\Facades\MenuBox;
use Digbly\Core\Facades\NavMenu;
use Digbly\Core\Facades\PageBlock;
use Digbly\Core\Facades\PageTemplate;
use Digbly\Core\Facades\Sidebar;
use Digbly\Core\Facades\ThemeSetting;
use Digbly\Core\Facades\Widget;
use Digbly\Core\Models\Pages\PageBlock as PageBlockModel;
use Digbly\Core\Models\ThemeSidebar;
use Digbly\Core\Support\Customizes\Customize as CustomizeBuilder;
use Digbly\Core\Support\Customizes\CustomizeControl;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\ServiceProvider;
use Modules\Ecommerce\Models\Product;

class FrontendServiceProvider extends ServiceProvider
{
    /**
     * Menu locations of the storefront, keyed by location name.
     */
    public const NAV_LOCATIONS = [
        'primary',
        'announcement',
        'services',
        'footer_shop',
        'footer_help',
        'footer_about',
        'product_help',
    ];

    /**
     * Customizer sections with their controls (`setting => control type`).
     */
    public const CUSTOMIZE_SECTIONS = [
        'fashion_hero' => [
            'hero_image' => 'image',
            'hero_image_secondary' => 'image',
            'hero_cta_url' => 'text',
        ],
        'fashion_editorial' => [
            'lookbook_image_1' => 'image',
            'lookbook_image_2' => 'image',
            'lookbook_image_3' => 'image',
            'lookbook_url' => 'text',
            'story_image' => 'image',
            'story_url' => 'text',
            'film_video_url' => 'text',
            'film_poster' => 'image',
            'film_credit' => 'text',
            'film_credit_url' => 'text',
        ],
        'fashion_contact' => [
            'phone' => 'text',
            'email' => 'text',
            'address' => 'text',
            'opening_hours' => 'text',
            'store_country' => 'text',
        ],
        'fashion_social' => [
            'social_instagram' => 'text',
            'social_facebook' => 'text',
            'social_tiktok' => 'text',
            'social_pinterest' => 'text',
            'social_youtube' => 'text',
        ],
    ];

    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        $this->registerAuthViews();
        $this->registerSidebars();
        $this->registerWidgets();
        $this->registerNavLocations();
        $this->registerMenuBoxes();
        $this->registerPageTemplates();
        $this->registerPageBlocks();
        $this->registerThemeSettings();
        $this->registerCustomizePanels();
        $this->registerViewComposer();
    }

    /**
     * Theme-owned overrides for the core auth screens. Prepending the path
     * makes the storefront's `auth::` views win over the vendor package.
     */
    protected function registerAuthViews(): void
    {
        if (is_dir(resource_path('views/auth'))) {
            view()->prependNamespace('auth', resource_path('views/auth'));
        }
    }

    /**
     * Register the sidebars widgets can be assigned to.
     */
    protected function registerSidebars(): void
    {
        Sidebar::make('sidebar', fn () => [
            'label' => __('frontend.sidebar_main'),
            'description' => __('frontend.sidebar_main_description'),
        ]);
    }

    /**
     * Register the widgets of the public site.
     */
    protected function registerWidgets(): void
    {
        Widget::make('categories', fn () => [
            'label' => __('frontend.widget_categories'),
            'description' => __('frontend.widget_categories_description'),
            'view' => 'frontend.components.widgets.categories',
            'component' => 'Widgets/Categories',
            'only' => ['sidebar'],
            'data' => fn (): array => [
                'categories' => app(SidebarData::class)
                    ->categories()
                    ->map(fn ($category) => PostPresenter::category($category))
                    ->values()
                    ->all(),
            ],
        ]);

        Widget::make('recent-posts', fn () => [
            'label' => __('frontend.widget_recent_posts'),
            'description' => __('frontend.widget_recent_posts_description'),
            'view' => 'frontend.components.widgets.recent-posts',
            'component' => 'Widgets/RecentPosts',
            'only' => ['sidebar'],
            'defaults' => ['limit' => 5],
            'data' => fn (ThemeSidebar $sidebar, array $data): array => [
                'posts' => $this->presentPosts(
                    app(SidebarData::class)->recent((int) ($data['limit'] ?? 5))
                ),
            ],
        ]);

        Widget::make('popular-posts', fn () => [
            'label' => __('frontend.widget_popular_posts'),
            'description' => __('frontend.widget_popular_posts_description'),
            'view' => 'frontend.components.widgets.popular-posts',
            'component' => 'Widgets/PopularPosts',
            'only' => ['sidebar'],
            'defaults' => ['limit' => 5],
            'data' => fn (ThemeSidebar $sidebar, array $data): array => [
                'posts' => $this->presentPosts(
                    app(SidebarData::class)->popular((int) ($data['limit'] ?? 5))
                ),
            ],
        ]);
    }

    /**
     * Editable navigation locations exposed in the admin menu builder.
     */
    protected function registerNavLocations(): void
    {
        foreach (self::NAV_LOCATIONS as $location) {
            NavMenu::make($location, fn () => [
                'label' => __('frontend.nav_'.$location),
                'description' => __('frontend.nav_'.$location.'_description'),
            ]);
        }
    }

    /**
     * Content sources the menu builder can pull store items from.
     */
    protected function registerMenuBoxes(): void
    {
        MenuBox::make('product-categories', CategoryMenuSource::class, fn () => [
            'label' => __('frontend.menu_box_categories'),
            'icon' => 'folder-tree',
            'field' => 'name',
            'priority' => 30,
        ]);

        MenuBox::make('products', ProductMenuSource::class, fn () => [
            'label' => __('frontend.menu_box_products'),
            'icon' => 'shopping-bag',
            'field' => 'name',
            'priority' => 40,
        ]);
    }

    protected function registerPageTemplates(): void
    {
        PageTemplate::make('landing', fn () => [
            'label' => __('frontend.page_template_landing'),
            'blocks' => [
                'content' => __('frontend.page_container_content'),
            ],
        ]);
    }

    /**
     * Register the blocks of the homepage builder. Headings and texts are block
     * fields, so they are translated per language in the admin.
     */
    protected function registerPageBlocks(): void
    {
        $blocks = [
            'hero' => ['component' => 'Blocks/Hero'],
            'category_tiles' => [
                'data' => fn (PageBlockModel $block, array $data): array => [
                    'categories' => array_slice(CategoryPresenter::tree(), 0, max(1, (int) ($data['limit'] ?? 5))),
                ],
            ],
            'new_arrivals' => [
                'data' => fn (PageBlockModel $block, array $data): array => [
                    'products' => ProductPresenter::collection($this->latestProducts((int) ($data['limit'] ?? 8))),
                ],
            ],
            'sale_edit' => [
                'data' => fn (PageBlockModel $block, array $data): array => [
                    'products' => ProductPresenter::collection($this->latestProducts((int) ($data['limit'] ?? 4), true)),
                ],
            ],
            'lookbook' => [],
            'film' => [],
            'story' => [],
            'journal' => [
                'data' => fn (PageBlockModel $block, array $data): array => [
                    'posts' => $this->presentPosts($this->postsForBlock($data, 3)),
                ],
            ],
            'posts' => [
                'component' => 'Blocks/Posts',
                'data' => fn (PageBlockModel $block, array $data): array => [
                    'posts' => $this->presentPosts($this->postsForBlock($data, 6)),
                ],
            ],
        ];

        foreach ($blocks as $key => $options) {
            PageBlock::make($key, fn () => array_merge([
                'label' => __('frontend.page_block_'.$key),
                'view' => 'frontend.components.blocks.'.str_replace('_', '-', $key),
                'translatable' => ['title', 'description'],
            ], $options));
        }
    }

    /**
     * @param  Collection<int, Post>  $posts
     * @return array<int, array<string, mixed>>
     */
    protected function presentPosts(Collection $posts): array
    {
        return $posts
            ->map(fn (Post $post) => PostPresenter::post($post))
            ->values()
            ->all();
    }

    /**
     * @param  array<string, mixed>  $data
     * @return Collection<int, Post>
     */
    protected function postsForBlock(array $data, int $default): Collection
    {
        return Post::query()
            ->published()
            ->with(['translations', 'categories.translations', 'author', 'media'])
            ->latest()
            ->limit(max(1, (int) ($data['limit'] ?? $default)))
            ->get();
    }

    /**
     * @return Collection<int, Product>
     */
    protected function latestProducts(int $limit, bool $onSale = false): Collection
    {
        return Product::query()
            ->published()
            ->with(['translations', 'variants', 'categories.translations'])
            ->when($onSale, fn (Builder $query) => $query->whereHas('variants', fn (Builder $variants) => $variants
                ->where('is_active', true)
                ->whereNotNull('compare_at_price')
                ->whereColumn('compare_at_price', '>', 'price')))
            ->latest()
            ->orderBy('id')
            ->limit(max(1, $limit))
            ->get();
    }

    /**
     * Theme settings edited in the customizer. They hold images, links and
     * contact details; translatable copy lives in page blocks and menus.
     */
    protected function registerThemeSettings(): void
    {
        $defaults = [
            'hero_cta_url' => '/collections/all',
            'lookbook_url' => '/collections/all',
            'story_url' => '/about',
            'store_country' => 'en:US, vi:VN',
        ];

        $keys = ['home_page'];

        foreach (self::CUSTOMIZE_SECTIONS as $controls) {
            $keys = array_merge($keys, array_keys($controls));
        }

        foreach ($keys as $key) {
            ThemeSetting::make($key)
                ->label(__('frontend.customize_'.$key))
                ->type('string')
                ->default($defaults[$key] ?? null)
                ->add();
        }
    }

    /**
     * Register the customizer panels of the public site.
     */
    protected function registerCustomizePanels(): void
    {
        Customize::register(function (CustomizeBuilder $customize): void {
            $customize->addSection('home_page_settings', [
                'title' => __('admin.customize.home_page'),
                'priority' => 1,
            ]);

            $customize->addControl(new CustomizeControl('home_page', [
                'label' => __('admin.customize.home_page'),
                'section' => 'home_page_settings',
                'settings' => 'home_page',
                'type' => 'homepage',
                'is_theme' => true,
            ]));

            $customize->addSection('widgets', [
                'title' => __('admin.customize.widgets_title'),
                'priority' => 3,
            ]);

            $customize->addControl(new CustomizeControl('widgets', [
                'label' => __('admin.customize.widgets_title'),
                'section' => 'widgets',
                'settings' => 'widgets',
                'type' => 'widgets',
                'is_theme' => true,
            ]));

            $priority = 10;

            foreach (self::CUSTOMIZE_SECTIONS as $section => $controls) {
                $customize->addSection($section, [
                    'title' => __('frontend.customize_'.$section),
                    'priority' => $priority += 2,
                ]);

                foreach ($controls as $key => $type) {
                    $customize->addControl(new CustomizeControl($key, [
                        'label' => __('frontend.customize_'.$key),
                        'section' => $section,
                        'settings' => $key,
                        'type' => $type,
                        'is_theme' => true,
                    ]));
                }
            }
        });
    }

    /**
     * Share the storefront shell data with every public layout render,
     * including error pages resolved outside FrontendController.
     */
    protected function registerViewComposer(): void
    {
        view()->composer(['frontend.layout', 'frontend.pages.*'], function ($view): void {
            $data = $view->getData();
            $navigation = app(NavigationData::class);
            $shared = [
                'siteName' => fn () => app(BrandData::class)->name(),
                'siteLogo' => fn () => app(BrandData::class)->logoUrl(),
                'navMenu' => fn () => $navigation->menu('primary'),
                'announcementNav' => fn () => $navigation->menu('announcement'),
                'footerShopNav' => fn () => $navigation->menu('footer_shop'),
                'footerHelpNav' => fn () => $navigation->menu('footer_help'),
                'footerAboutNav' => fn () => $navigation->menu('footer_about'),
                'languages' => fn () => app(SwitcherData::class)->languages(),
                'cart' => fn () => app(CartManager::class)->summary(),
                'flash' => fn () => [
                    'success' => session('success'),
                    'error' => session('error'),
                    'warning' => session('warning'),
                ],
            ];

            foreach ($shared as $key => $resolve) {
                if (! array_key_exists($key, $data)) {
                    $view->with($key, $resolve());
                }
            }
        });

        view()->composer('frontend.components.blocks.services', function ($view): void {
            $view->with('services', app(NavigationData::class)->menu('services'));
        });

        view()->composer('frontend.pages.product', function ($view): void {
            $view->with('helpNav', app(NavigationData::class)->menu('product_help'));
        });

        // Settings hold media ids; blocks need their public URL.
        view()->composer(['frontend.components.blocks.*'], function ($view): void {
            $view->with('themeImage', fn (string $key): string => (string) ThemeMedia::setting($key, ThemeMedia::asset('placeholder.svg')));
        });
    }
}
