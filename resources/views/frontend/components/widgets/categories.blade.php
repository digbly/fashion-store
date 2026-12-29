<section>
    <h2 class="eyebrow mb-4">{{ $widget['label'] ?? '' }}</h2>
    @forelse (($widget['data']['categories'] ?? []) as $category)
        <a href="{{ $category['url'] ?? '#' }}" class="flex justify-between border-b border-line py-2.5 text-sm hover:text-clay">
            <span>{{ $category['name'] }}</span>
            <span class="text-stone">{{ $category['posts_count'] }}</span>
        </a>
    @empty
        <p class="text-sm text-stone">{{ __('frontend.no_categories') }}</p>
    @endforelse
</section>
