<form action="{{ home_url('search') }}" method="get" role="search" class="flex w-full items-center gap-3 border-b border-ink">
    <label for="{{ $id }}" class="sr-only">{{ __('frontend.search') }}</label>
    <input id="{{ $id }}" type="search" name="q" value="{{ request()->query('q', '') }}" placeholder="{{ __('frontend.search_placeholder') }}" class="min-w-0 flex-1 bg-transparent py-3 text-base focus:outline-none">
    <button type="submit" class="inline-flex min-h-6 cursor-pointer items-center px-1 text-[11px] font-semibold uppercase tracking-[0.2em] hover:text-clay">{{ __('frontend.search') }}</button>
</form>
