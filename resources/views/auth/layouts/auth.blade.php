@extends('frontend.layout')

@section('content')
    <div class="shell py-14 sm:py-20">
        <div class="mx-auto max-w-xl">
            <header class="mb-8 text-center">
                <p class="eyebrow">@yield('auth-eyebrow', __('auth.eyebrow'))</p>
                <h1 class="display mt-3 text-4xl sm:text-5xl">@yield('auth-heading')</h1>
                @hasSection('auth-subtitle')
                    <p class="mx-auto mt-4 max-w-md text-sm leading-7 text-stone">@yield('auth-subtitle')</p>
                @endif
            </header>

            <div class="border border-line bg-white/70 p-6 sm:p-10">
                @if ($errors->any())
                    <div role="alert" class="mb-6 border-l-2 border-clay bg-white px-4 py-3 text-sm text-clay-dark">
                        {{ __('frontend.error') }}
                    </div>
                @endif

                @yield('auth-content')
            </div>
        </div>
    </div>
@endsection
