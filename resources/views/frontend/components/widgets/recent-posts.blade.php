<section>
    <h2 class="eyebrow mb-4">{{ $widget['label'] ?? '' }}</h2>
    @forelse (($widget['data']['posts'] ?? []) as $post)
        <div class="border-b border-line py-3">
            <a href="{{ $post['url'] ?? '#' }}" class="display block text-lg leading-snug hover:text-clay">{{ $post['title'] }}</a>
            @if (! empty($post['created_at']))
                <span class="text-xs text-stone">{{ \Illuminate\Support\Carbon::parse($post['created_at'])->translatedFormat('j M Y') }}</span>
            @endif
        </div>
    @empty
        <p class="text-sm text-stone">{{ __('frontend.widget_no_posts') }}</p>
    @endforelse
</section>
