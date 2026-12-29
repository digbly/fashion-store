@php
    $links = $paginator['links'] ?? [];
    $lastPage = $paginator['last_page'] ?? 1;
@endphp
@if ($lastPage > 1)
    <nav aria-label="{{ __('frontend.pagination') }}" class="mt-14 flex flex-wrap items-center justify-center gap-1">
        @foreach ($links as $link)
            @php
                $label = match (true) {
                    $loop->first => '←',
                    $loop->last => '→',
                    default => strip_tags((string) $link['label']),
                };
                $aria = $loop->first ? __('frontend.previous') : ($loop->last ? __('frontend.next') : null);
            @endphp
            @if (! empty($link['url']))
                <a href="{{ $link['url'] }}" @if (! empty($link['active'])) aria-current="page" @endif @if ($aria) aria-label="{{ $aria }}" @endif class="inline-flex h-10 min-w-10 items-center justify-center border px-3 text-sm {{ ! empty($link['active']) ? 'border-ink bg-ink text-paper' : 'border-line hover:border-ink' }}">{{ $label }}</a>
            @else
                <span class="inline-flex h-10 min-w-10 items-center justify-center border border-line px-3 text-sm text-stone/50">{{ $label }}</span>
            @endif
        @endforeach
    </nav>
@endif
