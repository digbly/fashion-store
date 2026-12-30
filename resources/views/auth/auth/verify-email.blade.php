@extends('auth::layouts.auth')

@section('title', __('auth.verify.title'))

@section('auth-heading', __('auth.verify.heading'))

@section('auth-content')
    <div class="space-y-5 text-center">
        <p class="text-sm leading-7 text-stone">{{ __('auth.verify.message', ['email' => $email]) }}</p>

        <a href="{{ admin_url() }}" class="btn btn-dark w-full">{{ __('auth.verify.continue') }}</a>

        <form method="POST" action="{{ route('verification.send') }}">
            @csrf

            <button type="submit" class="btn btn-line w-full">{{ __('auth.verify.resend') }}</button>
        </form>
    </div>
@endsection
