@extends('auth::layouts.auth')

@section('title'){{ session('success') ? __('auth.forgot.check_email') : __('auth.forgot.title') }}@endsection

@section('auth-heading'){{ session('success') ? __('auth.forgot.check_email') : __('auth.forgot.heading') }}@endsection

@section('auth-content')
    @if (session('success'))
        <div class="space-y-5 text-center">
            <p class="text-sm leading-7 text-stone">{{ __('auth.forgot.check_email_body') }}</p>

            <a href="{{ home_url('forgot-password') }}" class="btn btn-line w-full">{{ __('auth.forgot.send_another') }}</a>

            <a href="{{ home_url('login') }}" class="link-underline inline-block text-sm font-semibold text-ink">
                {{ __('auth.forgot.back_to_sign_in') }}
            </a>
        </div>
    @else
        <p class="mb-6 text-center text-sm leading-7 text-stone">{{ __('auth.forgot.subtitle') }}</p>

        <form method="POST" action="{{ home_url('forgot-password') }}" class="space-y-5" novalidate>
            @csrf

            <div>
                <label for="forgot-email" class="field-label">{{ __('auth.forgot.email_label') }}</label>
                <input
                    id="forgot-email"
                    name="email"
                    type="email"
                    value="{{ old('email') }}"
                    placeholder="{{ __('auth.forgot.email_placeholder') }}"
                    autocomplete="email"
                    required
                    class="field"
                    @error('email') aria-invalid="true" aria-describedby="forgot-email-error" @enderror
                >
                @error('email')
                    <p id="forgot-email-error" class="mt-1.5 text-xs text-clay" role="alert">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="btn btn-dark w-full">{{ __('auth.forgot.submit') }}</button>
        </form>

        <div class="mt-8 border-t border-line pt-6 text-center">
            <a href="{{ home_url('login') }}" class="link-underline inline-block text-sm font-semibold text-ink">
                {{ __('auth.forgot.back_to_sign_in') }}
            </a>
        </div>
    @endif
@endsection
