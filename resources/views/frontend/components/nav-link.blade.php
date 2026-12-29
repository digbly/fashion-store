@php
    $label = $item['label'] ?? '';
    $url = $item['url'] ?? null;
    $target = $item['target'] ?? null;

    // Root-relative paths, anchors and links to this host stay in the same tab;
    // anything else leaves the site.
    $isInternal = is_string($url) && $url !== '' && ((str_starts_with($url, '/') && ! str_starts_with($url, '//'))
        || str_starts_with($url, '#') || str_starts_with($url, url('/').'/'));
@endphp
@if (! is_string($url) || $url === '')
    <span class="{{ $class }}">{{ $label }}</span>
@elseif ($isInternal)
    <a href="{{ $url }}"@if ($target) target="{{ $target }}"@endif class="{{ $class }}">{{ $label }}</a>
@else
    <a href="{{ $url }}" target="{{ $target ?? '_blank' }}" rel="noreferrer" class="{{ $class }}">{{ $label }}</a>
@endif
