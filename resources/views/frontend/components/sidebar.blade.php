<aside class="{{ ($grid ?? false) ? 'grid gap-10 border-t border-line pt-10 sm:grid-cols-2 lg:grid-cols-3' : 'space-y-10' }}" aria-label="{{ __('frontend.sidebar') }}">
    @foreach (($widgets ?? []) as $widget)
        @include('frontend.components.widget-renderer', ['widget' => $widget])
    @endforeach
</aside>
