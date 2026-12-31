<?php

namespace Tests\Feature\Storefront;

use App\Providers\FrontendServiceProvider;
use Digbly\Core\Auth\Models\User;
use Digbly\Core\Models\MediaItem;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Modules\Ecommerce\Models\Product;
use Modules\Ecommerce\Support\Currency;
use Tests\TestCase;

class DemoSeedSmokeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Seeded media must not land in the developer's real storage.
        Storage::fake('public');
        $this->withoutVite();
        $this->artisan('demo:seed')->assertSuccessful();
    }

    public function test_seeded_storefront_pages_render_in_english_and_vietnamese(): void
    {
        $this->assertSame('USD', Currency::base());

        $this->get('/')
            ->assertOk()
            ->assertViewIs('frontend.pages.home')
            ->assertSee('Dressed for the turning season')
            ->assertSee('Just landed')
            ->assertSee('Free delivery over $150')
            ->assertDontSee('placeholder.svg');

        $this->get('/vi')
            ->assertOk()
            ->assertSee('Mặc đẹp khi mùa chuyển mình')
            ->assertSee('Miễn phí giao từ $150')
            ->assertSee('href="'.url('/vi/collections/all').'?sale=1"', false);

        foreach (['', '/vi'] as $prefix) {
            foreach ([
                '/collections/all', '/collections/women', '/collections/all?size=M&color=Navy',
                '/products/blossom-midi-dress', '/search?q=knit', '/cart', '/categories/style',
                '/posts/caring-for-knitwear', '/about', '/size-guide',
            ] as $path) {
                $this->get($prefix.$path)->assertOk();
            }
        }

        $this->get('/products/blossom-midi-dress')->assertSee('$128.00')->assertSee('Size guide');
        $this->get('/vi/products/blossom-midi-dress')->assertSee('Đầm midi in hoa')->assertSee('Thêm vào giỏ');
    }

    public function test_size_and_colour_filters_narrow_the_catalogue(): void
    {
        $this->get('/collections/all?color=Navy')
            ->assertOk()
            ->assertSee('Navy Tailored Blazer')
            ->assertDontSee('White Court Heels');

        $this->get('/collections/all?size=44')
            ->assertOk()
            ->assertSee('Tan Chukka Boots')
            ->assertDontSee('Garden Print Maxi Dress');
    }

    public function test_seeding_twice_does_not_duplicate_content(): void
    {
        $products = Product::query()->count();
        $media = MediaItem::query()->count();

        $this->artisan('demo:seed')->assertSuccessful();

        $this->assertSame($products, Product::query()->count());
        $this->assertSame($media, MediaItem::query()->count());
    }

    public function test_mobile_drawer_controls_have_distinct_labels_in_both_languages(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('data-open-label="Open menu"', false)
            ->assertSee('data-close-label="Close menu"', false)
            ->assertSee('data-expand-label="Expand menu: Women"', false)
            ->assertSee('data-collapse-label="Collapse menu: Women"', false)
            ->assertSee(':aria-expanded="menu"', false)
            ->assertSee(':aria-expanded="open"', false)
            ->assertDontSee('aria-label="Toggle menu"', false);

        $this->get('/vi')
            ->assertOk()
            ->assertSee('data-open-label="Mở menu"', false)
            ->assertSee('data-close-label="Đóng menu"', false)
            ->assertSee('data-expand-label="Mở rộng menu: Nữ"', false)
            ->assertSee('data-collapse-label="Thu gọn menu: Nữ"', false)
            ->assertDontSee('aria-label="Đóng/mở menu"', false);
    }

    public function test_admin_can_edit_storefront_settings(): void
    {
        $admin = User::factory()->create(['is_super_admin' => true]);

        $this->actingAs($admin, 'web')
            ->get('/admin/customize')
            ->assertOk()
            ->assertSee('Homepage hero')
            ->assertSee('Store contact')
            ->assertSee('Social links');

        $menus = $this->actingAs($admin, 'web')->get('/admin/menus')->assertOk();

        foreach (FrontendServiceProvider::NAV_LOCATIONS as $location) {
            $menus->assertSee(__('frontend.nav_'.$location), false);
        }
    }
}
