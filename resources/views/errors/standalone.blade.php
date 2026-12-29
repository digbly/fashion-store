{{-- Server errors must render without the database, menus or built assets. --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ rescue(fn () => __('frontend.'.$key), (string) $code, false) }}</title>
        @if (is_file(public_path('build/manifest.json')))
            @vite(['resources/js/frontend.js'])
        @endif
    </head>
    <body>
        <main class="mx-auto flex min-h-screen max-w-xl flex-col items-center justify-center px-6 text-center">
            <p class="eyebrow">{{ $code }}</p>
            <h1 class="display mt-4 text-5xl">{{ rescue(fn () => __('frontend.'.$key), '', false) }}</h1>
            <p class="mt-5 text-sm leading-7 text-stone">{{ rescue(fn () => __('frontend.'.$key.'_description'), '', false) }}</p>
            <a href="{{ url('/') }}" class="btn btn-dark mt-8">{{ rescue(fn () => __('frontend.back_home'), '', false) }}</a>
        </main>
    </body>
</html>
