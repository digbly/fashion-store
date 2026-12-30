@extends('auth::layouts.auth')

@section('title', __('auth.register.title'))

@section('auth-heading', __('auth.register.heading'))

@section('auth-subtitle', __('auth.register.subtitle'))

@section('auth-content')
    <form
        method="POST"
        action="{{ home_url('register') }}"
        class="space-y-5"
        x-data="{ showPassword: false }"
        novalidate
    >
        @csrf

        <div>
            <label for="register-name" class="field-label">{{ __('auth.register.name_label') }}</label>
            <input
                id="register-name"
                name="name"
                type="text"
                value="{{ old('name') }}"
                placeholder="{{ __('auth.register.name_placeholder') }}"
                autocomplete="name"
                required
                class="field"
                @error('name') aria-invalid="true" aria-describedby="register-name-error" @enderror
            >
            @error('name')
                <p id="register-name-error" class="mt-1.5 text-xs text-clay" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="register-email" class="field-label">{{ __('auth.register.email_label') }}</label>
            <input
                id="register-email"
                name="email"
                type="email"
                value="{{ old('email') }}"
                placeholder="{{ __('auth.register.email_placeholder') }}"
                autocomplete="email"
                required
                class="field"
                @error('email') aria-invalid="true" aria-describedby="register-email-error" @enderror
            >
            @error('email')
                <p id="register-email-error" class="mt-1.5 text-xs text-clay" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <div class="flex items-baseline justify-between gap-3">
                <label for="register-password" class="field-label">{{ __('auth.register.password_label') }}</label>
                <span class="mb-1.5 text-[11px] font-semibold uppercase tracking-[0.18em] text-stone">
                    {{ __('auth.register.password_hint') }}
                </span>
            </div>
            <div class="flex items-stretch gap-2">
                <input
                    id="register-password"
                    name="password"
                    type="password"
                    x-bind:type="showPassword ? 'text' : 'password'"
                    placeholder="{{ __('auth.register.password_placeholder') }}"
                    autocomplete="new-password"
                    minlength="8"
                    required
                    class="field"
                    @error('password') aria-invalid="true" aria-describedby="register-password-error" @enderror
                >
                <button
                    type="button"
                    class="shrink-0 cursor-pointer border border-line bg-white px-3 text-[11px] font-semibold uppercase tracking-[0.18em] text-stone transition-colors hover:border-ink hover:text-ink"
                    @click="showPassword = !showPassword"
                    :aria-pressed="showPassword.toString()"
                >
                    <span x-show="!showPassword">{{ __('auth.register.show_password') }}</span>
                    <span x-show="showPassword" x-cloak>{{ __('auth.register.hide_password') }}</span>
                </button>
            </div>
            @error('password')
                <p id="register-password-error" class="mt-1.5 text-xs text-clay" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="register-password-confirmation" class="field-label">{{ __('auth.register.confirm_password_label') }}</label>
            <input
                id="register-password-confirmation"
                name="password_confirmation"
                type="password"
                x-bind:type="showPassword ? 'text' : 'password'"
                placeholder="{{ __('auth.register.confirm_password_placeholder') }}"
                autocomplete="new-password"
                required
                class="field"
            >
        </div>

        @do_action('auth.register.form')

        <button type="submit" class="btn btn-dark w-full">{{ __('auth.register.submit') }}</button>
    </form>

    <p class="mt-8 border-t border-line pt-6 text-center text-sm text-stone">
        {{ __('auth.register.has_account') }}
        <a href="{{ home_url('login') }}" class="link-underline font-semibold text-ink">{{ __('auth.register.sign_in') }}</a>
    </p>
@endsection
