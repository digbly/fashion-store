<?php

namespace Tests\Feature\Frontend;

use Digbly\Core\Auth\Models\User;
use Digbly\Core\Facades\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthThemeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        Setting::set('sitename', 'Fashion Store');
        Setting::set('language', 'en');
        Setting::set('multiple_language', 'prefix');
    }

    public function test_english_auth_screens_are_themed_and_localized(): void
    {
        $pages = [
            '/login' => 'Sign in | Fashion Store',
            '/register' => 'Create an account | Fashion Store',
            '/forgot-password' => 'Reset your password | Fashion Store',
        ];

        foreach ($pages as $url => $title) {
            $this->get($url)
                ->assertOk()
                ->assertSee('<html lang="en">', false)
                ->assertSee('<title>'.$title.'</title>', false)
                ->assertSee('Fashion Store')
                ->assertSee('action="'.url($url).'"', false)
                ->assertDontSee('Digbly')
                ->assertDontSee('Laravel');
        }
    }

    public function test_vietnamese_auth_screens_are_themed_and_localized_under_locale_prefix(): void
    {
        $pages = [
            '/vi/login' => ['Đăng nhập | Fashion Store', 'Đăng nhập', '/vi/register', '/vi/forgot-password'],
            '/vi/register' => ['Tạo tài khoản | Fashion Store', 'Tạo tài khoản', '/vi/login', null],
            '/vi/forgot-password' => ['Đặt lại mật khẩu | Fashion Store', 'Đặt lại mật khẩu', '/vi/login', null],
        ];

        foreach ($pages as $url => [$title, $heading, $firstLink, $secondLink]) {
            $response = $this->get($url)
                ->assertOk()
                ->assertSee('<html lang="vi">', false)
                ->assertSee('<title>'.$title.'</title>', false)
                ->assertSee($heading)
                ->assertSee('action="'.url($url).'"', false)
                ->assertSee('href="'.url($firstLink).'"', false)
                ->assertDontSee('Digbly')
                ->assertDontSee('Sign in |');

            if ($secondLink !== null) {
                $response->assertSee('href="'.url($secondLink).'"', false);
            }
        }
    }

    public function test_vietnamese_storefront_sign_in_links_stay_localized(): void
    {
        $this->get('/vi')
            ->assertOk()
            ->assertSee('href="'.url('/vi/login').'"', false);

        $this->get('/')
            ->assertOk()
            ->assertSee('href="'.url('/login').'"', false);
    }

    public function test_unprefixed_auth_login_keeps_working(): void
    {
        $user = User::factory()->create([
            'email' => 'client@example.com',
            'password' => 'password',
        ]);

        $this->from('/login')
            ->post('/login', ['email' => 'client@example.com', 'password' => 'wrong-password'])
            ->assertRedirect('/login')
            ->assertSessionHasErrors('email');

        $this->post('/login', [
            'email' => 'client@example.com',
            'password' => 'password',
        ])
            ->assertRedirect(admin_url());

        $this->assertAuthenticatedAs($user, 'web');
    }

    public function test_locale_prefixed_login_keeps_existing_login_behaviour(): void
    {
        $user = User::factory()->create([
            'email' => 'client@example.com',
            'password' => 'password',
        ]);

        $this->from('/vi/login')
            ->post('/vi/login', ['email' => 'client@example.com', 'password' => 'wrong-password'])
            ->assertRedirect('/vi/login')
            ->assertSessionHasErrors(['email' => __('auth.failed')]);

        $this->post('/vi/login', [
            'email' => 'client@example.com',
            'password' => 'password',
            'remember' => '1',
        ])
            ->assertRedirect(admin_url());

        $this->assertAuthenticatedAs($user, 'web');
    }

    public function test_locale_prefixed_register_creates_the_account_and_redirects(): void
    {
        $this->post('/vi/register', [
            'name' => 'Khach Hang',
            'email' => 'new-client@example.com',
            'password' => 'secret-password',
            'password_confirmation' => 'secret-password',
        ])
            ->assertRedirect(route('verification.notice'));

        $this->assertAuthenticated('web');
        $this->assertDatabaseHas('users', ['email' => 'new-client@example.com']);
    }

    public function test_locale_prefixed_forgot_password_flashes_the_vietnamese_status(): void
    {
        User::factory()->create([
            'email' => 'client@example.com',
            'password' => 'password',
        ]);

        $this->from('/vi/forgot-password')
            ->post('/vi/forgot-password', ['email' => 'client@example.com'])
            ->assertRedirect('/vi/forgot-password')
            ->assertSessionHas('success', __('passwords.sent'));

        $this->get('/vi/forgot-password')
            ->assertOk()
            ->assertSee(__('passwords.sent'))
            ->assertSee('Kiểm tra email của bạn');
    }
}
