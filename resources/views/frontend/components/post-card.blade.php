<article class="group flex h-full flex-col">
    <a href="{{ $post['url'] ?? '#' }}" class="block aspect-[4/3] overflow-hidden bg-sand" tabindex="-1" aria-hidden="true">
        @if (! empty($post['image']))
            <img src="{{ $post['image'] }}" alt="" loading="lazy" class="h-full w-full object-cover transition duration-500 group-hover:scale-[1.03]">
        @endif
    </a>
    <div class="pt-4">
        <p class="flex flex-wrap items-center gap-3">
            @foreach (($post['categories'] ?? []) as $category)
                <a href="{{ $category['url'] ?? '#' }}" class="inline-flex min-h-6 items-center eyebrow hover:underline">{{ $category['name'] }}</a>
            @endforeach
            @if (! empty($post['created_at']))
                <time datetime="{{ $post['created_at'] }}" class="text-xs text-stone">{{ \Illuminate\Support\Carbon::parse($post['created_at'])->translatedFormat('j M Y') }}</time>
            @endif
        </p>
        <h3 class="display mt-2 text-2xl leading-snug"><a href="{{ $post['url'] ?? '#' }}" class="hover:text-clay">{{ $post['title'] }}</a></h3>
        @if (! empty($post['description']))
            <p class="mt-2 line-clamp-2 text-sm leading-7 text-stone">{{ $post['description'] }}</p>
        @endif
    </div>
</article>
