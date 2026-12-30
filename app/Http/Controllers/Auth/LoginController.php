<?php

namespace App\Http\Controllers\Auth;

use Digbly\Core\Auth\Http\Controllers\Web\LoginController as CoreLoginController;
use Digbly\Core\Auth\Http\Requests\Web\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

/**
 * Storefront login endpoint. It keeps the core controller behaviour but
 * translates the failed-credentials message for the active locale.
 */
class LoginController extends CoreLoginController
{
    public function store(LoginRequest $request): RedirectResponse
    {
        $credentials = $request->only('email', 'password');

        if (! Auth::guard('web')->attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withInput($request->only('email', 'redirect', 'remember'))
                ->withErrors(['email' => __('auth.failed')]);
        }

        $request->session()->regenerate();

        do_action('auth.login', Auth::guard('web')->user());

        return redirect()->intended($this->safeRedirect($request->input('redirect')) ?? admin_url());
    }
}
