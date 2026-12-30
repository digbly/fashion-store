@extends('auth::layouts.auth')

@section('title'){{ empty($token) ? __('auth.reset.invalid_title') : __('auth.reset.title') }}@endsection

@section('auth-heading'){{ empty($token) ? __('auth.reset.invalid_heading') : __('auth.reset.heading') }}@endsection

@section('auth-content')
    @if (empty($token))
        <p class="text-center text-sm leading-7 text-stone">{{ __('auth.reset.invalid_body') }}</p>

        <div class="mt-6 space-y-4 text-center">
            <a href="{{ home_url('forgot-password') }}" class="btn btn-dark w-full">{{ __('auth.reset.request_new') }}</a>
            <a href="{{ home_url('login') }}" class="link-underline inline-block text-sm font-semibold text-ink">
                {{ __('auth.reset.back_to_sign_in') }}
            </a>
        </div>
    @else
        <form
            method="POST"
            action="{{ route('password.update') }}"
            class="space-y-5"
            x-data="{ showPassword: false }"
            novalidate
        >
            @csrf

            <input type="hidden" name="token" value="{{ old('token', $token) }}">

            <div>
                <label for="reset-email" class="field-label">{{ __('auth.reset.email_label') }}</label>
                <input
                    id="reset-email"
                    name="email"
                    type="email"
                    value="{{ old('email', $email ?? '') }}"
                    placeholder="{{ __('auth.reset.email_placeholder') }}"
                    autocomplete="email"
                    required
                    class="field"
                    @error('email') aria-invalid="true" aria-describedby="reset-email-error" @enderror
                >
                @error('email')
                    <p id="reset-email-error" class="mt-1.5 text-xs text-clay" role="alert">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <div class="flex items-baseline justify-between gap-3">
                    <label for="reset-password" class="field-label">{{ __('auth.reset.password_label') }}</label>
                    <span class="mb-1.5 text-[11px] font-semibold uppercase tracking-[0.18em] text-stone">
                        {{ __('auth.reset.password_hint') }}
                    </span>
                </div>
                <div class="flex items-stretch gap-2">
                    <input
                        id="reset-password"
                        name="password"
                        type="password"
                        x-bind:type="showPassword ? 'text' : 'password'"
                        placeholder="{{ __('auth.reset.password_placeholder') }}"
                        autocomplete="new-password"
                        minlength="8"
                        required
                        class="field"
                        @error('password') aria-invalid="true" aria-describedby="reset-password-error" @enderror
                    >
                    <button
                        type="button"
                        class="shrink-0 cursor-pointer border border-line bg-white px-3 text-[11px] font-semibold uppercase tracking-[0.18em] text-stone transition-colors hover:border-ink hover:text-ink"
                        @click="showPassword = !showPassword"
                        :aria-pressed="showPassword.toString()"
                    >
                        <span x-show="!showPassword">{{ __('auth.reset.show_password') }}</span>
                        <span x-show="showPassword" x-cloak>{{ __('auth.reset.hide_password') }}</span>
                    </button>
                </div>
                @error('password')
                    <p id="reset-password-error" class="mt-1.5 text-xs text-clay" role="alert">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="reset-password-confirmation" class="field-label">{{ __('auth.reset.confirm_password_label') }}</label>
                <input
                    id="reset-password-confirmation"
                    name="password_confirmation"
                    type="password"
                    x-bind:type="showPassword ? 'text' : 'password'"
                    placeholder="{{ __('auth.reset.confirm_password_placeholder') }}"
                    autocomplete="new-password"
                    required
                    class="field"
                >
            </div>

            <button type="submit" class="btn btn-dark w-full">{{ __('auth.reset.submit') }}</button>
        </form>

        <div class="mt-8 border-t border-line pt-6 text-center">
            <a href="{{ home_url('login') }}" class="link-underline inline-block text-sm font-semibold text-ink">
                {{ __('auth.reset.back_to_sign_in') }}
            </a>
        </div>
    @endif
@endsection
