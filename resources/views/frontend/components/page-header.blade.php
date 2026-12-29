<header class="border-b border-line">
    <div class="shell py-10 sm:py-14">
        <nav aria-label="{{ __('frontend.breadcrumb') }}" class="mb-4 text-xs text-stone">
            <ol class="flex flex-wrap items-center gap-2">
                <li><a href="{{ home_url() }}" class="hover:text-clay">{{ __('frontend.home') }}</a></li>
                @foreach (($crumbs ?? []) as $label => $url)
                    <li aria-hidden="true">/</li>
                    <li><a href="{{ $url }}" class="hover:text-clay">{{ $label }}</a></li>
                @endforeach
                <li aria-hidden="true">/</li>
                <li aria-current="page" class="text-ink">{{ $title }}</li>
            </ol>
        </nav>
        <h1 class="display text-4xl sm:text-6xl">{{ $title }}</h1>
        @if (! empty($description))
            <p class="mt-4 max-w-2xl text-sm leading-7 text-stone">{{ $description }}</p>
        @endif
    </div>
</header>
