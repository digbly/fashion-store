@extends('auth::layouts.auth')

@section('title', __('auth.login.title'))

@section('auth-heading', __('auth.login.heading'))

@section('auth-subtitle', __('auth.login.subtitle'))

@section('auth-content')
    <form
        method="POST"
        action="{{ home_url('login') }}"
        class="space-y-5"
        x-data="{ showPassword: false }"
        novalidate
    >
        @csrf

        <input type="hidden" name="redirect" value="{{ old('redirect', $redirect ?? '') }}">

        <div>
            <label for="login-email" class="field-label">{{ __('auth.login.email_label') }}</label>
            <input
                id="login-email"
                name="email"
                type="email"
                value="{{ old('email') }}"
                placeholder="{{ __('auth.login.email_placeholder') }}"
                autocomplete="email"
                required
                class="field"
                @error('email') aria-invalid="true" aria-describedby="login-email-error" @enderror
            >
            @error('email')
                <p id="login-email-error" class="mt-1.5 text-xs text-clay" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <div class="flex items-baseline justify-between gap-3">
                <label for="login-password" class="field-label">{{ __('auth.login.password_label') }}</label>
                <a href="{{ home_url('forgot-password') }}" class="mb-1.5 text-[11px] font-semibold uppercase tracking-[0.18em] text-clay hover:underline">
                    {{ __('auth.login.forgot_password') }}
                </a>
            </div>
            <div class="flex items-stretch gap-2">
                <input
                    id="login-password"
                    name="password"
                    type="password"
                    x-bind:type="showPassword ? 'text' : 'password'"
                    placeholder="{{ __('auth.login.password_placeholder') }}"
                    autocomplete="current-password"
                    required
                    class="field"
                    @error('password') aria-invalid="true" aria-describedby="login-password-error" @enderror
                >
                <button
                    type="button"
                    class="shrink-0 cursor-pointer border border-line bg-white px-3 text-[11px] font-semibold uppercase tracking-[0.18em] text-stone transition-colors hover:border-ink hover:text-ink"
                    @click="showPassword = !showPassword"
                    :aria-pressed="showPassword.toString()"
                >
                    <span x-show="!showPassword">{{ __('auth.login.show_password') }}</span>
                    <span x-show="showPassword" x-cloak>{{ __('auth.login.hide_password') }}</span>
                </button>
            </div>
            @error('password')
                <p id="login-password-error" class="mt-1.5 text-xs text-clay" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <label class="flex cursor-pointer items-center gap-2.5 text-sm text-stone">
            <input type="hidden" name="remember" value="0">
            <input type="checkbox" name="remember" value="1" @checked(old('remember', true)) class="h-4 w-4 accent-ink">
            <span>{{ __('auth.login.remember_me') }}</span>
        </label>

        @do_action('auth.login.form')

        <button type="submit" class="btn btn-dark w-full">{{ __('auth.login.submit') }}</button>
    </form>

    @if (! empty($providers))
        <div class="mt-8 border-t border-line pt-6">
            <p class="mb-3 text-center text-[11px] font-semibold uppercase tracking-[0.2em] text-stone">
                {{ __('auth.login.or_continue_with') }}
            </p>

            <div class="grid grid-cols-2 gap-3">
                @foreach ($providers as $provider)
                    @php
                        $providerParams = ['driver' => $provider['value']];

                        if (! empty($redirect)) {
                            $providerParams['redirect'] = $redirect;
                        }
                    @endphp

                    <a href="{{ route('social.redirect', $providerParams) }}" class="btn btn-line !px-4">
                        {{ $provider['label'] }}
                    </a>
                @endforeach
            </div>
        </div>
    @endif

    <p class="mt-8 border-t border-line pt-6 text-center text-sm text-stone">
        {{ __('auth.login.no_account') }}
        <a href="{{ home_url('register') }}" class="link-underline font-semibold text-ink">{{ __('auth.login.create_account') }}</a>
    </p>
@endsection
