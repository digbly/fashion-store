@if (! empty($widget['view']) && view()->exists($widget['view']))
    @include($widget['view'], ['widget' => $widget, 'data' => $widget['data'] ?? []])
@endif
